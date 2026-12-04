<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-[#1E3A5F]">Mis grupos</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-4 px-4 py-6 sm:px-6">
        @forelse ($grupos as $g)
            <article class="rounded-lg border border-[#DCE6F2] bg-white p-4 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-lg font-bold text-[#1E3A5F]">
                        {{ $g['grupo']->grado }}° {{ $g['grupo']->letraGrupo }}
                    </h3>
                    <span class="rounded-full bg-[#EAF3FC] px-3 py-1 text-sm font-bold text-[#1E3A5F]">
                        {{ $g['alumnos'] }} {{ $g['alumnos'] === 1 ? 'alumno' : 'alumnos' }}
                    </span>
                </div>

                <p class="mt-1 text-xs text-[#667085]">Ciclo {{ $g['grupo']->cicloEsc }}</p>

                <p class="mt-3 text-sm font-semibold text-[#263548]">Asignaturas que imparto</p>
                <div class="mt-1 flex flex-wrap gap-2">
                    @foreach ($g['asignaturas'] as $nombre)
                        <span class="rounded-full border border-[#DCE6F2] px-3 py-1 text-sm text-[#263548]">{{ $nombre }}</span>
                    @endforeach
                </div>
            </article>

                        <a href="{{ route('docente.grupos.show', $g['grupo']->idGrupo) }}"
                   class="mt-4 flex min-h-12 w-full items-center justify-center rounded-lg bg-[#1E3A5F] px-5 py-3 text-base font-bold text-white transition hover:bg-[#2563A6] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2563A6] sm:w-auto">
                    Ver alumnos
                </a>



        @empty
            <p class="rounded-lg border border-dashed border-[#DCE6F2] bg-white px-4 py-8 text-center text-[#667085]">
                Aún no tienes grupos asignados.
            </p>
        @endforelse
    </div>
</x-app-layout>