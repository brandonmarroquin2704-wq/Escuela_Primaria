<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\AsignacionDocenteAsignatura;
use App\Models\Calificacion;
use App\Models\Grupo;
use App\Models\PeriodoEscolar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CalificacionesHijosSeeder extends Seeder
{
    public function run(): void
    {
        $ciclo = Grupo::where('estado', true)->orderByDesc('cicloEsc')->value('cicloEsc');

        $periodos = PeriodoEscolar::where('cicloEscolar', $ciclo)->orderBy('fechaInicio')->take(3)->get();

        if ($periodos->count() < 3) {
            $this->command->error("Faltan los 3 periodos del ciclo {$ciclo}.");
            return;
        }

        $total = 0;

        DB::transaction(function () use ($ciclo, $periodos, &$total) {
            PeriodoEscolar::whereIn('idPeriodo', $periodos->pluck('idPeriodo'))->update(['estado' => true]);

            $grupos = Grupo::where('cicloEsc', $ciclo)->where('estado', true)->get();

            foreach ($grupos as $grupo) {
                $asignaciones = AsignacionDocenteAsignatura::where('grupo_idGrupo', $grupo->idGrupo)
                    ->where('estado', true)
                    ->get();

                $alumnos = Alumno::where('grupo_idGrupo', $grupo->idGrupo)->where('estado', true)->get();

                foreach ($alumnos as $alumno) {
                    $base = 6.5 + (crc32('h' . $alumno->idAlumno) % 33) / 10;

                    foreach ($asignaciones as $asig) {
                        foreach ($periodos as $periodo) {
                            $ruido = ((crc32("{$alumno->idAlumno}-{$asig->asignatura_idAsignatura}-{$periodo->idPeriodo}") % 21) - 10) / 10;
                            $valor = round(min(10, max(5, $base + $ruido)), 1);

                            Calificacion::updateOrCreate(
                                [
                                    'alumno_idAlumno' => $alumno->idAlumno,
                                    'asignatura_idAsignatura' => $asig->asignatura_idAsignatura,
                                    'periodo_escolar_idPeriodo' => $periodo->idPeriodo,
                                ],
                                [
                                    'valor' => $valor,
                                    'observacion' => null,
                                    'fechaRegistro' => now()->subDays(8),
                                    'fechaLimiteEdicion' => now()->subDay(),
                                    'estado' => true,
                                    'usuario_idUsuario' => $asig->docente_idUsuario,
                                ]
                            );
                            $total++;
                        }
                    }
                }
            }
        });

        $this->command->info("Listo: {$total} calificaciones generadas en el ciclo {$ciclo}.");
    }
}