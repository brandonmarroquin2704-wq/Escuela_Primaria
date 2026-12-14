<?php

namespace App\Services;

use setasign\Fpdi\Fpdi;

class BoletaPlantillaPdf
{
    private const ALTO = 793.701;

    // x, y (origen abajo a la izquierda), ancho máximo
    private const POS = [
        'nombre'  => [186, 684, 245],
        'curp'    => [468, 684, 125],
        'escuela' => [95, 664, 262],
        'cct'     => [380, 664, 78],
        'turno'   => [484, 664, 44],
        'grupo'   => [560, 664, 36],
        'colX'    => ['lenguajes' => 103, 'saberes' => 169, 'etica' => 238],
        'filaY'   => [1 => 600, 2 => 576, 3 => 552],
        'finalCampoY' => 528,
        'finalGrado'  => [451, 566],
        'promovida'   => [448, 598],
        'noPromovida' => [560, 598],
    ];

    // Zona inferior a tapar (QR, autoridad, sello, lugar y fecha): x, y inferior, ancho, alto
    private const TAPAR = [0, 0, 0, 0];

    private const CAMPOS = [
        'lenguajes' => ['espanol', 'ingles', 'educacion artistica'],
        'saberes'   => ['matematicas', 'ciencias naturales'],
        'etica'     => ['historia', 'geografia', 'formacion civica y etica'],
    ];

    public function datos($boleta, $hijo, array $escuela): array
    {
        $periodos = $boleta['periodos']->values();
        $filas = $boleta['filas'];
        $limpia = fn ($t) => mb_strtolower(strtr(trim($t), ['Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u']));

        $campos = [];
        foreach (self::CAMPOS as $clave => $materias) {
            $delCampo = $filas->filter(fn ($f) => in_array($limpia($f['nombre']), $materias, true));
            foreach ($periodos as $i => $p) {
                $vals = $delCampo->map(fn ($f) => $f['notas']->has($p->idPeriodo) ? (float) $f['notas'][$p->idPeriodo]->valor : null)
                    ->filter(fn ($v) => $v !== null);
                $campos[$clave][$i + 1] = ($delCampo->isNotEmpty() && $vals->count() === $delCampo->count())
                    ? round($vals->avg(), 1) : null;
            }
        }

        $promCampos = collect($campos)->map(function ($ps) {
            $v = collect($ps)->filter(fn ($x) => $x !== null);
            return $v->isNotEmpty() ? round($v->avg(), 1) : null;
        });
        $conProm = $promCampos->filter(fn ($x) => $x !== null);
        $final = $boleta['promedioFinal'] ?? ($conProm->isNotEmpty() ? (int) round($conProm->avg()) : null);
        $completo = collect($campos)->every(fn ($ps) => collect($ps)->every(fn ($x) => $x !== null));
        $promovido = $boleta['promovido'] ?? ($completo && $final !== null ? $final >= config('escuela.minimo_aprobatorio', 6) : null);

        return [
            'nombre' => trim(preg_replace('/\s+/', ' ', $hijo->nombre.' '.$hijo->apellidoPaterno.' '.$hijo->apellidoMaterno)),
            'curp' => $hijo->curp ?? '',
            'escuela' => $escuela['nombre'] ?? '',
            'cct' => $escuela['cct'] ?? '',
            'turno' => $escuela['turno'] ?? '',
            'grupo' => $hijo->grupo->grado.'° '.$hijo->grupo->letraGrupo,
            'campos' => $campos,
            'promCampos' => $promCampos->all(),
            'final' => $final,
            'promovido' => $promovido,
        ];
    }

    public function render(array $d, bool $calibrar = false): string
    {
        $pdf = new Fpdi('P', 'pt', [609.449, self::ALTO]);
        $pdf->SetAutoPageBreak(false);
        $pdf->AddPage();
        $pdf->setSourceFile(storage_path('app/plantillas/boleta_6to.pdf'));
        $pdf->useTemplate($pdf->importPage(1), 0, 0, 609.449, self::ALTO);

        [$tx, $ty, $tw, $th] = self::TAPAR;
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect($tx, self::ALTO - $ty - $th, $tw, $th, 'F');

        $pdf->SetTextColor(0, 0, 0);

        foreach (['nombre', 'curp', 'escuela', 'cct', 'turno', 'grupo'] as $k) {
            [$x, $y, $w] = self::POS[$k];
            $this->ajustado($pdf, $x, $y, $w, (string) $d[$k]);
        }

        $pdf->SetFont('Helvetica', '', 9);
        foreach (self::POS['colX'] as $clave => $x) {
            foreach (self::POS['filaY'] as $periodo => $y) {
                $v = $d['campos'][$clave][$periodo] ?? null;
                $this->centrado($pdf, $x, $y, $v !== null ? number_format($v, 1) : '');
            }
            $p = $d['promCampos'][$clave] ?? null;
            $this->centrado($pdf, $x, self::POS['finalCampoY'], $p !== null ? number_format($p, 1) : '');
        }

        $pdf->SetFont('Helvetica', 'B', 11);
        $this->texto($pdf, self::POS['finalGrado'][0], self::POS['finalGrado'][1], $d['final'] !== null ? (string) $d['final'] : '');
        if ($d['promovido'] === true) {
            $this->texto($pdf, self::POS['promovida'][0], self::POS['promovida'][1], 'X');
        } elseif ($d['promovido'] === false) {
            $this->texto($pdf, self::POS['noPromovida'][0], self::POS['noPromovida'][1], 'X');
        }

        if ($calibrar) {
            $this->cuadricula($pdf);
        }

        return $pdf->Output('S');
    }

    private function convertir(string $t): string
    {
        return iconv('UTF-8', 'windows-1252//TRANSLIT', $t) ?: $t;
    }

    private function texto(Fpdi $pdf, float $x, float $y, string $t): void
    {
        $pdf->Text($x, self::ALTO - $y, $this->convertir($t));
    }

    private function centrado(Fpdi $pdf, float $x, float $y, string $t): void
    {
        $t = $this->convertir($t);
        $pdf->Text($x - $pdf->GetStringWidth($t) / 2, self::ALTO - $y, $t);
    }

    private function ajustado(Fpdi $pdf, float $x, float $y, float $max, string $t): void
    {
        $t = $this->convertir($t);
        $tam = 9;
        do {
            $pdf->SetFont('Helvetica', '', $tam);
            $tam -= 0.5;
        } while ($pdf->GetStringWidth($t) > $max && $tam >= 5);
        $pdf->Text($x, self::ALTO - $y, $t);
    }

    private function cuadricula(Fpdi $pdf): void
    {
        $pdf->SetFont('Helvetica', '', 6);
        $pdf->SetDrawColor(255, 0, 0);
        $pdf->SetTextColor(255, 0, 0);
        $pdf->SetLineWidth(0.2);
        for ($x = 0; $x <= 610; $x += 50) {
            $pdf->Line($x, 0, $x, self::ALTO);
            $pdf->Text($x + 1, 8, (string) $x);
        }
        for ($y = 0; $y <= 794; $y += 50) {
            $pdf->Line(0, self::ALTO - $y, 609.449, self::ALTO - $y);
            $pdf->Text(1, self::ALTO - $y - 1, (string) $y);
        }
    }
}