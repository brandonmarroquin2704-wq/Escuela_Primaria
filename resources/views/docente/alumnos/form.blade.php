@php $editando = $alumno->exists; @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-lg font-bold text-[#1E3A5F]">
            {{ $editando ? 'Editar alumno' : 'Registrar alumno' }} · {{ $grupo->grado }}° {{ $grupo->letraGrupo }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-xl space-y-4 px-4 py-6 sm:px-6">
        <a href="{{ route('docente.grupos.show', $grupo->idGrupo) }}" class="text-sm font-semibold text-[#2563A6] hover:underline">
            ← Volver al grupo
        </a>

        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $editando ? route('docente.alumnos.update', [$grupo->idGrupo, $alumno->idAlumno]) : route('docente.alumnos.store', $grupo->idGrupo) }}"
              class="space-y-4 rounded-lg border border-[#DCE6F2] bg-white p-4 shadow-sm">
            @csrf
            @if ($editando) @method('PUT') @endif

            @foreach ([
                ['nombre', 'Nombre', 20],
                ['apellidoPaterno', 'Apellido paterno', 35],
                ['apellidoMaterno', 'Apellido materno', 45],
            ] as [$campo, $etiqueta, $max])
                <div>
                    <label for="{{ $campo }}" class="block text-sm font-semibold text-[#263548]">{{ $etiqueta }}</label>
                    <input id="{{ $campo }}" name="{{ $campo }}" type="text" maxlength="{{ $max }}" required
                           value="{{ old($campo, $alumno->$campo) }}"
                           class="mt-1 block min-h-12 w-full rounded-lg border border-[#DCE6F2] px-3 py-2 text-base focus:border-[#2563A6] focus:outline-none focus:ring-2 focus:ring-[#2563A6]">
                </div>
            @endforeach

            <p class="text-sm text-[#667085]">El alumno se registra en el grupo {{ $grupo->grado }}° {{ $grupo->letraGrupo }}.</p>

            <button type="submit"
                    class="flex min-h-12 w-full items-center justify-center rounded-lg bg-[#1E3A5F] px-5 py-3 text-base font-bold text-white transition hover:bg-[#2563A6] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2563A6]">
                {{ $editando ? 'Guardar cambios' : 'Registrar alumno' }}
            </button>
        </form>
    </div>
</x-app-layout>