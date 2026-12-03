@props([
    'action',
    'method' => 'POST',
    'titulo' => '¿Confirmar acción?',
    'mensaje' => '',
    'textoConfirmar' => 'Confirmar',
    'textoCancelar' => 'Cancelar',
    'tipo' => 'peligro',
    'contenedor' => 'inline-flex',
])

@php
    $id = 'confirmar-' . \Illuminate\Support\Str::random(8);
    $metodo = strtoupper($method);

    $estilos = [
        'peligro' => [
            'fondo' => 'bg-red-100',
            'icono' => 'text-red-600',
            'boton' => 'bg-red-600 hover:bg-red-700 focus-visible:ring-red-600',
        ],
        'aviso' => [
            'fondo' => 'bg-amber-100',
            'icono' => 'text-amber-600',
            'boton' => 'bg-amber-600 hover:bg-amber-700 focus-visible:ring-amber-600',
        ],
        'exito' => [
            'fondo' => 'bg-green-100',
            'icono' => 'text-green-600',
            'boton' => 'bg-green-600 hover:bg-green-700 focus-visible:ring-green-600',
        ],
    ][$tipo] ?? [
        'fondo' => 'bg-red-100',
        'icono' => 'text-red-600',
        'boton' => 'bg-red-600 hover:bg-red-700 focus-visible:ring-red-600',
    ];
@endphp

<div x-data="{ abierto: false, enviando: false }"
     x-on:keydown.escape.window="abierto = false"
     x-effect="if (abierto) $nextTick(() => document.getElementById('{{ $id }}-cancelar')?.focus())"
     class="{{ $contenedor }}">

    <button type="button" x-on:click="abierto = true" {{ $attributes }}>
        {{ $slot }}
    </button>

    <template x-teleport="body">
        <div x-show="abierto"
             style="display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 9999; padding: 1rem; overflow-y: auto;"
             class="flex items-center justify-center"
             role="dialog"
             aria-modal="true"
             aria-labelledby="{{ $id }}-titulo"
             aria-describedby="{{ $id }}-mensaje">

            <div x-show="abierto"
                 x-transition.opacity
                 x-on:click="abierto = false"
                 style="position: fixed; top: 0; right: 0; bottom: 0; left: 0; background-color: rgba(17, 24, 39, 0.6);"></div>

            <div x-show="abierto"
                 x-transition
                 style="position: relative; width: 100%; max-width: 28rem; margin: auto;"
                 class="rounded-xl bg-white p-5 shadow-xl sm:p-6">

                <div class="flex items-start gap-4">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full {{ $estilos['fondo'] }}" aria-hidden="true">
                        @if ($tipo === 'exito')
                            <svg class="h-6 w-6 {{ $estilos['icono'] }}" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0z" clip-rule="evenodd" />
                            </svg>
                        @else
                            <svg class="h-6 w-6 {{ $estilos['icono'] }}" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.3 3.2a2 2 0 0 1 3.4 0l6 10.4A2 2 0 0 1 16 16.6H4a2 2 0 0 1-1.7-3L8.3 3.2zM10 7a1 1 0 0 0-1 1v3a1 1 0 1 0 2 0V8a1 1 0 0 0-1-1zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </span>

                    <div class="min-w-0">
                        <h3 id="{{ $id }}-titulo" class="break-words text-lg font-bold text-gray-900">{{ $titulo }}</h3>
                        @if ($mensaje)
                            <p id="{{ $id }}-mensaje" class="mt-2 break-words text-sm text-gray-600">{{ $mensaje }}</p>
                        @endif
                    </div>
                </div>

                <form method="POST"
                      action="{{ $action }}"
                      x-on:submit="enviando = true"
                      style="display: flex; flex-wrap: wrap-reverse; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                    @csrf
                    @if ($metodo !== 'POST')
                        @method($metodo)
                    @endif

                    <button type="button"
                            id="{{ $id }}-cancelar"
                            x-on:click="abierto = false"
                            style="flex: 1 1 9rem;"
                            class="min-h-11 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-400">
                        {{ $textoCancelar }}
                    </button>

                    <button type="submit"
                            x-bind:disabled="enviando"
                            style="flex: 1 1 9rem;"
                            class="min-h-11 rounded-lg px-4 py-2 text-sm font-semibold text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-60 {{ $estilos['boton'] }}">
                        {{ $textoConfirmar }}
                    </button>
                </form>
            </div>
        </div>
    </template>
</div>