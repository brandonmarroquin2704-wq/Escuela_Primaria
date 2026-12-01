<?php


namespace App\Http\Controllers;


use App\Models\Alumno;
use App\Models\AsignacionDocenteAsignatura;
use Illuminate\Http\Request;
use App\Models\Grupo;


class GrupoDocenteController extends Controller
{
    public function index(Request $request)
    {
        $docenteId = (int) $request->user()->usuario->idUsuario;


        $asignaciones = AsignacionDocenteAsignatura::with(['grupo', 'asignatura'])
            ->where('docente_idUsuario', $docenteId)
            ->where('estado', true)
            ->whereHas('grupo', fn ($q) => $q->where('estado', true))
            ->whereHas('asignatura', fn ($q) => $q->where('estado', true))
            ->get();


        $grupos = $asignaciones->groupBy('grupo_idGrupo')->map(fn ($items) => [
            'grupo' => $items->first()->grupo,
            'asignaturas' => $items->pluck('asignatura.nombre')->sort()->values(),
            'alumnos' => Alumno::where('grupo_idGrupo', $items->first()->grupo_idGrupo)
                ->where('estado', true)
                ->count(),
        ])->sortBy(fn ($g) => $g['grupo']->grado . $g['grupo']->letraGrupo)->values();


        return view('docente.grupos.index', compact('grupos'));
    }


    public function show(Request $request, Grupo $grupo)
    {
        $docenteId = (int) $request->user()->usuario->idUsuario;


        $asignaciones = AsignacionDocenteAsignatura::with('asignatura')
            ->where('docente_idUsuario', $docenteId)
            ->where('grupo_idGrupo', $grupo->idGrupo)
            ->where('estado', true)
            ->whereHas('asignatura', fn ($q) => $q->where('estado', true))
            ->get();


        abort_if($asignaciones->isEmpty() || ! $grupo->estado, 403, 'No tienes acceso a este grupo.');


        $alumnos = Alumno::where('grupo_idGrupo', $grupo->idGrupo)
            ->orderByDesc('estado')
            ->orderBy('apellidoPaterno')
            ->orderBy('apellidoMaterno')
            ->orderBy('nombre')
            ->get();


        $asignaturas = $asignaciones->pluck('asignatura.nombre')->sort()->values();
        $asignacionesLista = $asignaciones->sortBy('asignatura.nombre')->values();


        return view('docente.grupos.show', compact('grupo', 'alumnos', 'asignaturas', 'asignacionesLista'));
    }
}