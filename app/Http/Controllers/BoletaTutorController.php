<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\TutorAlumno;
use App\Services\BoletaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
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

    /** Descarga de la boleta en PDF (la vista tutor.boleta_pdf se crea en el siguiente paso). */
    public function pdf(int $alumno): Response
    {
        $hijo = $this->hijoAutorizado($alumno);

        return Pdf::loadView('tutor.boleta_pdf', [
                'hijo'    => $hijo,
                'boleta'  => $this->boletas->construir($hijo),
                'escuela' => config('escuela'),
            ])
            ->setPaper('letter', 'landscape')
            ->download('boleta-' . Str::slug($hijo->nombre . ' ' . $hijo->apellidoPaterno) . '.pdf');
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