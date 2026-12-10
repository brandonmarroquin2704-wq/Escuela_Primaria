<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\TutorAlumno;
use App\Services\BoletaService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BoletaTutorController extends Controller
{
    public function __construct(private BoletaService $boletas)
    {
    }

    public function show(int $alumno): View
    {
        $hijo = $this->hijoAutorizado($alumno);
        $boleta = $this->boletas->construir($hijo);

        return view('tutor.boleta', [
            'hijo'            => $hijo,
            'periodos'        => $boleta['periodos'],
            'filas'           => $boleta['filas'],
            'promedioGeneral' => $boleta['promedioFinal'],
            'boleta'          => $boleta,
        ]);
    }

    /** El tutor solo puede ver a sus hijos con relación activa. */
    private function hijoAutorizado(int $alumno): Alumno
    {
        TutorAlumno::where('usuario_idUsuario', Auth::user()->usuario->idUsuario)
            ->where('alumno_idAlumno', $alumno)
            ->where('estado', true)
            ->firstOrFail();

        $hijo = Alumno::with('grupo')->where('estado', true)->findOrFail($alumno);

        abort_if(! $hijo->grupo, 404, 'El alumno no tiene un grupo asignado.');

        return $hijo;
    }
}