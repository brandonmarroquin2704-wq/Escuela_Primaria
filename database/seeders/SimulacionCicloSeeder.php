<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\AsignacionDocenteAsignatura;
use App\Models\Asignatura;
use App\Models\Calificacion;
use App\Models\Grupo;
use App\Models\PeriodoEscolar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SimulacionCicloSeeder extends Seeder
{
    private const PERIODOS_A_CERRAR = 3;

    private const MATERIAS = [
        'Ciencias naturales',
        'Educación Artística',
        'Español',
        'Formación cívica y ética',
        'Geografía',
        'Historia',
        'Inglés',
        'Matemáticas',
    ];

    private const NOMBRES = [
        'Sofía', 'Mateo', 'Valentina', 'Santiago', 'Camila', 'Sebastián', 'Regina', 'Emiliano',
        'Ximena', 'Leonardo', 'Renata', 'Diego', 'Fernanda', 'Daniel', 'Isabella', 'Gael',
        'Mariana', 'Ángel', 'Julieta', 'Adrián', 'Paola', 'Iker',
    ];

    private const PATERNOS = [
        'García', 'Hernández', 'López', 'Martínez', 'González', 'Pérez', 'Rodríguez', 'Sánchez',
        'Ramírez', 'Flores', 'Torres', 'Díaz', 'Vázquez', 'Morales', 'Jiménez', 'Reyes',
        'Cruz', 'Ortiz', 'Gutiérrez', 'Ruiz', 'Mendoza', 'Aguilar',
    ];

    private const MATERNOS = [
        'Castillo', 'Romero', 'Herrera', 'Medina', 'Castro', 'Vargas', 'Ramos', 'Guerrero',
        'Navarro', 'Rojas', 'Salazar', 'Delgado', 'Soto', 'Silva', 'Campos', 'Ibarra',
        'Luna', 'Fuentes', 'Núñez', 'Cabrera', 'Peña', 'Rivera',
    ];

    public function run(): void
    {
        $grupo = Grupo::where('grado', 6)
            ->where('letraGrupo', 'A')
            ->where('estado', true)
            ->orderByDesc('cicloEsc')
            ->first();

        if (! $grupo) {
            $this->command->error('No existe un grupo 6° A activo. Créalo desde /grupos y vuelve a ejecutar.');
            return;
        }

        $periodos = PeriodoEscolar::where('cicloEscolar', $grupo->cicloEsc)
            ->orderBy('fechaInicio')
            ->get();

        if ($periodos->count() < self::PERIODOS_A_CERRAR) {
            $this->command->error("Faltan periodos del ciclo {$grupo->cicloEsc}. Necesitas 3 en /periodos-escolares, con el mismo ciclo del grupo.");
            return;
        }

        $docenteId = (int) $grupo->idMaestro;

        DB::transaction(function () use ($grupo, $periodos, $docenteId) {
            PeriodoEscolar::whereIn('idPeriodo', $periodos->pluck('idPeriodo'))->update(['estado' => true]);

            $asignaturas = collect(self::MATERIAS)->map(function ($nombre) use ($grupo, $docenteId) {
                $asignatura = Asignatura::firstOrCreate(
                    ['nombre' => $nombre],
                    ['descripcion' => 'Materia de 6° grado', 'estado' => true]
                );

                AsignacionDocenteAsignatura::updateOrCreate(
                    ['grupo_idGrupo' => $grupo->idGrupo, 'asignatura_idAsignatura' => $asignatura->idAsignatura],
                    ['docente_idUsuario' => $docenteId, 'estado' => true]
                );

                return $asignatura;
            });

            $alumnos = collect(range(0, 21))->map(function ($i) use ($grupo) {
                return Alumno::firstOrCreate(
                    [
                        'nombre' => self::NOMBRES[$i],
                        'apellidoPaterno' => self::PATERNOS[$i],
                        'apellidoMaterno' => self::MATERNOS[$i],
                        'grupo_idGrupo' => $grupo->idGrupo,
                    ],
                    [
                        'fNac' => now()->setDate(2014 + ($i % 2), 1 + ($i % 12), 1 + ($i % 27))->toDateString(),
                        'estado' => true,
                    ]
                );
            });

            $cerrados = $periodos->take(self::PERIODOS_A_CERRAR);

            foreach ($alumnos as $alumno) {
                $base = 5.5 + (crc32('a' . $alumno->idAlumno) % 45) / 10;

                foreach ($asignaturas as $asignatura) {
                    foreach ($cerrados as $periodo) {
                        $ruido = ((crc32("{$alumno->idAlumno}-{$asignatura->idAsignatura}-{$periodo->idPeriodo}") % 21) - 10) / 10;
                        $valor = round(min(10, max(5, $base + $ruido)), 1);

                        Calificacion::updateOrCreate(
                            [
                                'alumno_idAlumno' => $alumno->idAlumno,
                                'asignatura_idAsignatura' => $asignatura->idAsignatura,
                                'periodo_escolar_idPeriodo' => $periodo->idPeriodo,
                            ],
                            [
                                'valor' => $valor,
                                'observacion' => null,
                                'fechaRegistro' => now()->subDays(8),
                                'fechaLimiteEdicion' => now()->subDay(),
                                'estado' => true,
                                'usuario_idUsuario' => $docenteId,
                            ]
                        );
                    }
                }
            }
        });

        $this->command->info('Listo: 22 alumnos, ' . count(self::MATERIAS) . ' materias y ' . self::PERIODOS_A_CERRAR . ' periodos cerrados en 6° A (' . $grupo->cicloEsc . ').');
    }
}