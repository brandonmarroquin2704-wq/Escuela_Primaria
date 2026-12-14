<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Grupo;
use App\Services\BoletaPlantillaPdf;
use App\Services\BoletaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BoletaDocenteController extends Controller
{
    public function __construct(
        private BoletaService $boletas,
        private BoletaPlantillaPdf $plantilla,
    ) {
    }

    public function pdf(Request $request, Grupo $grupo, Alumno $alumno)
    {
        $docenteId = (int) $request->user()->usuario->idUsuario;

        abort_if(
            ! $grupo->estado || (int) $grupo->idMaestro !== $docenteId,
            403,
            'Solo el docente titular del grupo puede descargar la boleta.'
        );

        $alumno->load('grupo');

        $datos = $this->plantilla->datos(
            $this->boletas->construir($alumno),
            $alumno,
            (array) config('escuela')
        );

        $contenido = $this->plantilla->render($datos, $request->boolean('calibrar'));
        $archivo = 'boleta-' . Str::slug($alumno->nombre . ' ' . $alumno->apellidoPaterno) . '.pdf';

        return response($contenido, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => ($request->boolean('calibrar') ? 'inline' : 'attachment') . '; filename="' . $archivo . '"',
        ]);
    }
}