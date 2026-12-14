@php
    $periodos = $boleta['periodos'];
    $filas = $boleta['filas'];
    $nombre = trim(preg_replace('/\s+/', ' ', $hijo->nombre.' '.$hijo->apellidoPaterno.' '.$hijo->apellidoMaterno));
    $grupo = $hijo->grupo->grado.'° '.$hijo->grupo->letraGrupo;
    $ciclo = $hijo->grupo->cicloEsc;
    $nombreEscuela = $escuela['nombre'] ?? 'Escuela Primaria';
    $cct = $escuela['cct'] ?? null;
    $turno = $escuela['turno'] ?? null;
    $curp = $hijo->curp ?? null;

    $titularModelo = \App\Models\User::find($hijo->grupo->idMaestro);
    $titular = $titularModelo
        ? trim(preg_replace('/\s+/', ' ', ($titularModelo->nombre ?? $titularModelo->name ?? '').' '.($titularModelo->apellidoPaterno ?? '').' '.($titularModelo->apellidoMaterno ?? '')))
        : null;

    $quitar = fn ($t) => mb_strtolower(strtr(trim($t), ['Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u']));

    $mapa = [
        'Lenguajes' => ['espanol', 'ingles', 'educacion artistica'],
        'Saberes y pensamiento científico' => ['matematicas', 'ciencias naturales'],
        'Ética, naturaleza y sociedades' => ['historia', 'geografia', 'formacion civica y etica'],
    ];

    $campos = collect($mapa)->map(function ($materias, $titulo) use ($filas, $periodos, $quitar) {
        $delCampo = $filas->filter(fn ($f) => in_array($quitar($f['nombre']), $materias, true));
        $porPeriodo = [];
        foreach ($periodos as $p) {
            $vals = $delCampo->map(fn ($f) => $f['notas']->has($p->idPeriodo) ? (float) $f['notas'][$p->idPeriodo]->valor : null)->filter(fn ($v) => $v !== null);
            $porPeriodo[$p->idPeriodo] = ($vals->count() === $delCampo->count() && $vals->isNotEmpty()) ? round($vals->avg(), 1) : null;
        }
        $validos = collect($porPeriodo)->filter(fn ($v) => $v !== null);
        return [
            'titulo' => $titulo,
            'materias' => $delCampo->pluck('nombre')->implode(', '),
            'periodos' => $porPeriodo,
            'promedio' => $validos->isNotEmpty() ? round($validos->avg(), 1) : null,
            'completo' => $delCampo->isNotEmpty() && $validos->count() === $periodos->count(),
        ];
    })->filter(fn ($c) => $c['materias'] !== '')->values();

    $conPromedio = $campos->whereNotNull('promedio');
    $final = $boleta['promedioFinal']
        ?? ($conPromedio->isNotEmpty() ? (int) round($conPromedio->avg('promedio')) : null);
    $completo = $campos->isNotEmpty() && $campos->every(fn ($c) => $c['completo']);
    $promovido = $boleta['promovido']
        ?? ($completo && $final !== null ? $final >= config('escuela.minimo_aprobatorio', 6) : null);
    $ordinal = [1 => '1er', 2 => '2do', 3 => '3er'];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
    h1 { text-align: center; font-size: 18px; margin: 0 0 2px; }
    .sup { text-align: center; font-size: 10px; letter-spacing: 1px; color: #333; }
    .sub { text-align: center; margin: 2px 0 12px; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #444; padding: 6px 6px; }
    th { background: #dbeafe; text-align: center; }
    td.c { text-align: center; }
    .datos td { border: 1px solid #999; padding: 4px 6px; }
    .datos .et { background: #f1f5f9; font-weight: bold; width: 18%; }
    .mat { font-size: 9px; color: #555; }
    .final td { background: #eff6ff; font-weight: bold; }
    .firma { margin-top: 45px; text-align: center; }
    .linea { border-top: 1px solid #111; width: 260px; margin: 0 auto 4px; }
    .obs { height: 55px; }
</style>
</head>
<body>
    <div class="sup">SISTEMA EDUCATIVO NACIONAL</div>
    <h1>BOLETA DE EVALUACIÓN</h1>
    <div class="sub">{{ $hijo->grupo->grado }}° GRADO DE EDUCACIÓN PRIMARIA · CICLO ESCOLAR {{ $ciclo }}</div>

    <table class="datos">
        <tr>
            <td class="et">Escuela</td>
            <td colspan="3">{{ $nombreEscuela }}</td>
        </tr>
        <tr>
            <td class="et">CCT</td>
            <td>{{ $cct ?? '—' }}</td>
            <td class="et">Turno</td>
            <td>{{ $turno ?? '—' }}</td>
        </tr>
        <tr>
            <td class="et">Alumno(a)</td>
            <td colspan="3">{{ $nombre }}</td>
        </tr>
        <tr>
            <td class="et">CURP</td>
            <td>{{ $curp ?? '—' }}</td>
            <td class="et">Grado y grupo</td>
            <td>{{ $grupo }}</td>
        </tr>
        <tr>
            <td class="et">Docente titular</td>
            <td colspan="3">{{ $titular ?: '—' }}</td>
        </tr>
    </table>
    <br>

    <table>
        <thead>
            <tr>
                <th style="text-align:left">Campos formativos</th>
                @foreach ($periodos as $i => $p)
                    <th>{{ $ordinal[$i + 1] ?? ($i + 1).'o' }} periodo</th>
                @endforeach
                <th>Promedio</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($campos as $campo)
                <tr>
                    <td>
                        <strong>{{ $campo['titulo'] }}</strong><br>
                        <span class="mat">{{ $campo['materias'] }}</span>
                    </td>
                    @foreach ($periodos as $p)
                        <td class="c">{{ $campo['periodos'][$p->idPeriodo] !== null ? number_format($campo['periodos'][$p->idPeriodo], 1) : '—' }}</td>
                    @endforeach
                    <td class="c"><strong>{{ $campo['promedio'] !== null ? number_format($campo['promedio'], 1) : '—' }}</strong></td>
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

    <p style="margin: 14px 0 4px"><strong>Observaciones y sugerencias sobre los aprendizajes:</strong></p>
    <div class="obs" style="border:1px solid #999"></div>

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