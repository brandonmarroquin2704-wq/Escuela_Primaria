<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AsignacionDocenteAsignatura;
use App\Models\Grupo;
use App\Services\BoletaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BoletaDocenteController extends Controller
{
    public function __construct(private BoletaService $boletas)
    {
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

        return Pdf::loadView('tutor.boleta_pdf', [
                'hijo'    => $alumno,
                'boleta'  => $this->boletas->construir($alumno),
                'escuela' => config('escuela'),
            ])
            ->setPaper('letter', 'landscape')
            ->download('boleta-' . Str::slug($alumno->nombre . ' ' . $alumno->apellidoPaterno) . '.pdf');
    }
}