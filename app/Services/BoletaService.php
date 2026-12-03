<?php

namespace App\Services;

use App\Models\Alumno;
use App\Models\AsignacionDocenteAsignatura;
use App\Models\Calificacion;
use App\Models\PeriodoEscolar;

class BoletaService
{
    /**
     * Arma todos los datos de la boleta de un alumno (pantalla y PDF).
     * Solo usa calificaciones publicadas. Todos los promedios son enteros.
     */
    public function construir(Alumno $hijo): array
    {
        $periodos = PeriodoEscolar::where('estado', true)
            ->where('cicloEscolar', $hijo->grupo->cicloEsc)
            ->orderBy('fechaInicio')
            ->get();

        $asignaturas = AsignacionDocenteAsignatura::with('asignatura')
            ->where('grupo_idGrupo', $hijo->grupo_idGrupo)
            ->where('estado', true)
            ->get()
            ->pluck('asignatura')
            ->filter()
            ->unique('idAsignatura')
            ->sortBy('nombre');

        $publicadas = Calificacion::publicadas()
            ->where('alumno_idAlumno', $hijo->idAlumno)
            ->whereIn('periodo_escolar_idPeriodo', $periodos->pluck('idPeriodo'))
            ->get()
            ->groupBy('asignatura_idAsignatura');

        // Una fila por asignatura
        $filas = $asignaturas->map(function ($asignatura) use ($publicadas, $periodos) {
            $notas = $publicadas->get($asignatura->idAsignatura, collect())
                ->keyBy('periodo_escolar_idPeriodo');

            $valores = $notas->pluck('valor')->map(fn ($v) => (float) $v);

            return [
                'idAsignatura' => $asignatura->idAsignatura,
                'nombre'       => $asignatura->nombre,
                'campo'        => $asignatura->campoFormativo,
                'notas'        => $notas,
                'promedio'     => $valores->isNotEmpty() ? $this->entero($valores->avg()) : null,
                'parcial'      => $valores->isNotEmpty() && $valores->count() < $periodos->count(),
            ];
        })->values();

        // Una sección por campo formativo, con su promedio por periodo
        $campos = collect(config('escuela.campos', []))->map(function ($nombre, $clave) use ($filas, $periodos) {
            $filasCampo = $filas->where('campo', $clave)->values();

            $porPeriodo = $periodos->mapWithKeys(function ($periodo) use ($filasCampo) {
                $valores = $filasCampo
                    ->map(fn ($f) => $f['notas']->get($periodo->idPeriodo)?->valor)
                    ->filter(fn ($v) => $v !== null)
                    ->map(fn ($v) => (float) $v);

                return [$periodo->idPeriodo => $valores->isNotEmpty() ? $this->entero($valores->avg()) : null];
            });

            $conNota = $porPeriodo->filter(fn ($v) => $v !== null);

            return [
                'clave'      => $clave,
                'nombre'     => $nombre,
                'filas'      => $filasCampo,
                'porPeriodo' => $porPeriodo,
                'promedio'   => $conNota->isNotEmpty() ? $this->entero($conNota->avg()) : null,
                'completo'   => $filasCampo->isEmpty() || $conNota->count() === $periodos->count(),
            ];
        });

        $conPromedio = $campos->filter(fn ($c) => $c['promedio'] !== null);
        $promedioFinal = $conPromedio->isNotEmpty() ? $this->entero($conPromedio->avg('promedio')) : null;

        $completo = $periodos->isNotEmpty()
            && $campos->filter(fn ($c) => $c['filas']->isNotEmpty())->every(fn ($c) => $c['completo']);

        return [
            'periodos'      => $periodos,
            'filas'         => $filas,
            'campos'        => $campos,
            'sinCampo'      => $filas->whereNull('campo')->values(),
            'promedioFinal' => $promedioFinal,
            'completo'      => $completo,
            'promovido'     => $this->promovido((int) $hijo->grupo->grado, $promedioFinal, $completo),
        ];
    }

    /**
     * true = promovido, false = no promovido, null = pendiente (faltan calificaciones).
     */
    private function promovido(int $grado, ?int $promedioFinal, bool $completo): ?bool
    {
        if (in_array($grado, config('escuela.grados_sin_reprobacion', [1, 2]), true)) {
            return true;
        }

        if ($promedioFinal === null || ! $completo) {
            return null;
        }

        return $promedioFinal >= config('escuela.minimo_aprobatorio', 6);
    }

    private function entero(float|int $numero): int
    {
        return (int) round($numero);
    }
}