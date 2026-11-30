<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AsignacionDocenteAsignatura;
use App\Models\Grupo;
use Illuminate\Http\Request;

class AlumnoDocenteController extends Controller
{
    private function autorizar(Request $request, Grupo $grupo): void
    {
        $tieneAsignacion = AsignacionDocenteAsignatura::where('docente_idUsuario', (int) $request->user()->usuario->idUsuario)
            ->where('grupo_idGrupo', $grupo->idGrupo)
            ->where('estado', true)
            ->whereHas('asignatura', fn ($q) => $q->where('estado', true))
            ->exists();

        abort_unless($tieneAsignacion && $grupo->estado, 403, 'No tienes acceso a este grupo.');
    }

    private function delGrupo(Grupo $grupo, Alumno $alumno): void
    {
        abort_unless((int) $alumno->grupo_idGrupo === (int) $grupo->idGrupo, 404);
    }

    private function reglas(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:20'],
            'apellidoPaterno' => ['required', 'string', 'max:35'],
            'apellidoMaterno' => ['required', 'string', 'max:45'],
        ];
    }

    private function nombres(): array
    {
        return [
            'nombre' => 'nombre',
            'apellidoPaterno' => 'apellido paterno',
            'apellidoMaterno' => 'apellido materno',
            'fNac' => 'fecha de nacimiento',
        ];
    }

    public function create(Request $request, Grupo $grupo)
    {
        $this->autorizar($request, $grupo);

        return view('docente.alumnos.form', ['grupo' => $grupo, 'alumno' => new Alumno()]);
    }

    public function store(Request $request, Grupo $grupo)
    {
        $this->autorizar($request, $grupo);

        $datos = $request->validate($this->reglas(), [], $this->nombres());

        $datos['estado'] = true;
        $datos['fechaRegistro'] = now()->toDateString();
        $datos['grupo_idGrupo'] = $grupo->idGrupo;

        Alumno::create($datos);

        return redirect()->route('docente.grupos.show', $grupo->idGrupo)
            ->with('success', 'Alumno registrado correctamente.');
    }

    public function edit(Request $request, Grupo $grupo, Alumno $alumno)
    {
        $this->autorizar($request, $grupo);
        $this->delGrupo($grupo, $alumno);

        return view('docente.alumnos.form', compact('grupo', 'alumno'));
    }

    public function update(Request $request, Grupo $grupo, Alumno $alumno)
    {
        $this->autorizar($request, $grupo);
        $this->delGrupo($grupo, $alumno);

        $datos = $request->validate($this->reglas(), [], $this->nombres());

        $alumno->update($datos);

        return redirect()->route('docente.grupos.show', $grupo->idGrupo)
            ->with('success', 'Alumno actualizado correctamente.');
    }

    public function estado(Request $request, Grupo $grupo, Alumno $alumno)
    {
        $this->autorizar($request, $grupo);
        $this->delGrupo($grupo, $alumno);

        $alumno->update(['estado' => ! $alumno->estado]);

        return redirect()->route('docente.grupos.show', $grupo->idGrupo)
            ->with('success', $alumno->estado ? 'Alumno reactivado.' : 'Alumno inactivado.');
    }
}