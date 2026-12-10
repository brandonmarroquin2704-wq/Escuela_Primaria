@php
    $periodos = $boleta['periodos'];
    $filas = $boleta['filas'];
    $nombre = trim(preg_replace('/\s+/', ' ', $hijo->nombre.' '.$hijo->apellidoPaterno.' '.$hijo->apellidoMaterno));
    $grupo = $hijo->grupo->grado.'° '.$hijo->grupo->letraGrupo;
    $ciclo = $hijo->grupo->cicloEsc;
    $conPromedio = $filas->whereNotNull('promedio');
    $final = $boleta['promedioFinal']
        ?? ($conPromedio->isNotEmpty() ? (int) round($conPromedio->avg('promedio')) : null);
    $promovido = $boleta['promovido'];
    $nombreEscuela = $escuela['nombre'] ?? 'Escuela Primaria';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
    h1 { text-align: center; font-size: 18px; margin: 0 0 2px; }
    .sub { text-align: center; margin-bottom: 12px; color: #333; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #444; padding: 5px 6px; }
    th { background: #dbeafe; text-align: center; }
    td.c { text-align: center; }
    .datos td { border: none; padding: 2px 0; }
    .final td { background: #eff6ff; font-weight: bold; }
    .firma { margin-top: 50px; text-align: center; }
    .linea { border-top: 1px solid #111; width: 260px; margin: 0 auto 4px; }
</style>
</head>
<body>
    <h1>BOLETA DE EVALUACIÓN</h1>
    <div class="sub">{{ $nombreEscuela }} · Ciclo escolar {{ $ciclo }}</div>

    <table class="datos">
        <tr>
            <td><strong>Alumno(a):</strong> {{ $nombre }}</td>
            <td><strong>Grado y grupo:</strong> {{ $grupo }}</td>
        </tr>
    </table>
    <br>

    <table>
        <thead>
            <tr>
                <th style="text-align:left">Materia</th>
                @foreach ($periodos as $p)
                    <th>{{ $p->nombre }}</th>
                @endforeach
                <th>Promedio</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($filas as $fila)
                <tr>
                    <td>{{ $fila['nombre'] }}</td>
                    @foreach ($periodos as $p)
                        <td class="c">
                            {{ $fila['notas']->has($p->idPeriodo) ? number_format($fila['notas'][$p->idPeriodo]->valor, 1) : '—' }}
                        </td>
                    @endforeach
                    <td class="c"><strong>{{ $fila['promedio'] ?? '—' }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="{{ $periodos->count() + 2 }}" class="c">Sin materias asignadas.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="final">
                <td colspan="{{ $periodos->count() + 1 }}">PROMEDIO FINAL DE GRADO</td>
                <td class="c">{{ $final ?? '—' }}</td>
            </tr>
        </tfoot>
    </table>

    <p style="margin-top:14px">
        <strong>Resultado:</strong>
        @if ($promovido === true) PROMOVIDA(O)
        @elseif ($promovido === false) NO PROMOVIDA(O)
        @else PENDIENTE (faltan calificaciones)
        @endif
    </p>

    <div class="firma">
        <div class="linea"></div>
        Firma de la madre, padre o persona tutora
    </div>
</body>
</html>