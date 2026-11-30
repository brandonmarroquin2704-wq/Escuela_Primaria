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

        <section class="rounded-lg border border-[#DCE6F2] bg-white p-4 shadow-sm">
            <p class="text-xs text-[#667085]">Ciclo {{ $grupo->cicloEsc }}</p>
            <p class="mt-2 text-sm font-semibold text-[#263548]">Asignaturas que imparto en este grupo</p>
            <div class="mt-1 flex flex-wrap gap-2">
                @foreach ($asignaturas as $nombre)
                    <span class="rounded-full border border-[#DCE6F2] px-3 py-1 text-sm text-[#263548]">{{ $nombre }}</span>
                @endforeach
            </div>
        </section>

        <section class="rounded-lg border border-[#DCE6F2] bg-white p-4 shadow-sm">
            <h3 class="text-lg font-bold text-[#1E3A5F]">Alumnos ({{ $alumnos->where('estado', true)->count() }} activos)</h3>

            <ul class="mt-3 divide-y divide-[#DCE6F2]">
                @forelse ($alumnos as $alumno)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                        <div>
                            <p class="font-semibold text-[#263548]">
                                {{ $alumno->apellidoPaterno }} {{ $alumno->apellidoMaterno }} {{ $alumno->nombre }}
                            </p>
                            <p class="text-xs text-[#667085]">Nacimiento: {{ \Carbon\Carbon::parse($alumno->fNac)->format('d/m/Y') }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $alumno->estado ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-700' }}">
                            {{ $alumno->estado ? 'Activo' : 'Inactivo' }}
                        </span>
                    </li>
                @empty
                    <li class="py-6 text-center text-[#667085]">Este grupo aún no tiene alumnos registrados.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-app-layout>