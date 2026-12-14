@php
    $esTitular = (int) $grupo->idMaestro === (int) auth()->user()->usuario->idUsuario;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-[#1E3A5F]">
            Grupo {{ $grupo->grado }}° {{ $grupo->letraGrupo }}
        </h2>
    </x-slot>


    <div class="mx-auto max-w-3xl space-y-4 px-4 py-6 sm:px-6">
        <a href="{{ route('docente.grupos.index') }}" class="text-sm font-semibold text-[#2563A6] hover:underline">
            ← Volver a mis grupos
        </a>


        @if (session('success'))
            <div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif


        <section class="rounded-lg border border-[#DCE6F2] bg-white p-4 shadow-sm">
            <p class="text-xs text-[#667085]">Ciclo {{ $grupo->cicloEsc }}</p>
            <p class="mt-2 text-sm font-semibold text-[#263548]">Asignaturas que imparto en este grupo</p>
            <div class="mt-1 flex flex-wrap gap-2">
                @foreach ($asignacionesLista as $asignacion)
                    <a href="{{ route('docente.calificaciones.index', ['asignacion' => $asignacion->id]) }}"
                       class="inline-flex min-h-12 items-center rounded-full border border-[#2563A6] px-4 py-2 text-sm font-bold text-[#2563A6] hover:bg-[#EAF3FC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2563A6]">
                        {{ $asignacion->asignatura->nombre }} · Calificar
                    </a>
                @endforeach
            </div>
        </section>


        <a href="{{ route('docente.alumnos.create', $grupo->idGrupo) }}"
           class="flex min-h-12 w-full items-center justify-center rounded-lg bg-[#1E3A5F] px-5 py-3 text-base font-bold text-white transition hover:bg-[#2563A6] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2563A6] sm:w-auto">
            Registrar alumno
        </a>


        <section class="rounded-lg border border-[#DCE6F2] bg-white p-4 shadow-sm">
            <h3 class="text-lg font-bold text-[#1E3A5F]">Alumnos ({{ $alumnos->where('estado', true)->count() }} activos)</h3>


            <ul class="mt-3 divide-y divide-[#DCE6F2]">
                @forelse ($alumnos as $alumno)
                    @php
                        $nombreCorto = trim($alumno->nombre . ' ' . $alumno->apellidoPaterno);
                    @endphp
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="break-words font-semibold {{ $alumno->estado ? 'text-[#263548]' : 'text-[#667085]' }}">
                                {{ $alumno->apellidoPaterno }} {{ $alumno->apellidoMaterno }} {{ $alumno->nombre }}
                            </p>
                            <span class="mt-1 inline-block rounded-full px-3 py-1 text-xs font-bold {{ $alumno->estado ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-700' }}">
                                {{ $alumno->estado ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>


                        <div class="flex flex-wrap gap-2">
                            @if ($alumno->estado && $esTitular)
                                <a href="{{ route('docente.boleta.pdf', [$grupo->idGrupo, $alumno->idAlumno]) }}"
                                   class="flex min-h-12 items-center justify-center rounded-lg border border-[#1E3A5F] bg-[#1E3A5F] px-4 py-2 font-bold text-white hover:bg-[#2563A6] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2563A6]">
                                    Boleta PDF
                                </a>
                            @endif

                            <a href="{{ route('docente.alumnos.edit', [$grupo->idGrupo, $alumno->idAlumno]) }}"
                               class="flex min-h-12 items-center justify-center rounded-lg border border-[#2563A6] px-4 py-2 font-bold text-[#2563A6] hover:bg-[#EAF3FC]">
                                Editar
                            </a>

                            <x-confirmar-accion
                                :action="route('docente.alumnos.estado', [$grupo->idGrupo, $alumno->idAlumno])"
                                method="PATCH"
                                :tipo="$alumno->estado ? 'peligro' : 'exito'"
                                :titulo="$alumno->estado ? '¿Inactivar a ' . $nombreCorto . '?' : '¿Reactivar a ' . $nombreCorto . '?'"
                                :mensaje="$alumno->estado
                                    ? 'El alumno quedará como inactivo. Podrás reactivarlo cuando lo necesites.'
                                    : 'El alumno volverá a aparecer como activo en el grupo.'"
                                :texto-confirmar="$alumno->estado ? 'Sí, inactivar' : 'Sí, reactivar'"
                                text-cancelar="Cancelar"
                                class="flex min-h-12 items-center justify-center rounded-lg border px-4 py-2 font-bold {{ $alumno->estado ? 'border-red-200 bg-red-50 text-red-700 hover:bg-red-100' : 'border-green-200 bg-green-50 text-green-800 hover:bg-green-100' }}">
                                {{ $alumno->estado ? 'Inactivar' : 'Reactivar' }}
                            </x-confirmar-accion>
                        </div>
                    </li>
                @empty
                    <li class="py-6 text-center text-[#667085]">Este grupo aún no tiene alumnos registrados.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-app-layout>