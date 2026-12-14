<?php


use App\Http\Controllers\{
    AccesoController,
    AlumnoController,
    AlumnoDocenteController,
    AsignacionDocenteAsignaturaController,
    AsignaturaController,
    BoletaDocenteController,
    BoletaTutorController,
    CalificacionDocenteController,
    DashboardController,
    ForoDocenteController,
    ForoTutorController,
    GrupoController,
    GrupoDocenteController,
    PeriodoEscolarController,
    ProfileController,
    RolController,
    SolicitudDocenteController,
    SolicitudTutorController,
    TutorAlumnoController,
    UsuarioController
};
use Illuminate\Support\Facades\Route;


/*
 * Genera las rutas de un catálogo con sus permisos por acción.
 *   $uri      prefijo de la URL y de los nombres (usuarios => usuarios.index, ...)
 *   $param    nombre del parámetro de ruta ({usuario}, {id}, ...)
 *   $show     true para agregar la ruta show
 *   $borrar   permiso para destroy; null = el módulo no elimina
 */
$crud = function (string $uri, string $controlador, string $modulo, string $param, bool $show = false, ?string $borrar = null) {
    Route::controller($controlador)->prefix($uri)->name("$uri.")->group(function () use ($modulo, $param, $show, $borrar) {
        $permiso = fn (string $accion) => "permiso:$modulo,$accion";
        $ruta = '{' . $param . '}';


        Route::get('/', 'index')->middleware($permiso('Consultar'))->name('index');
        Route::get('create', 'create')->middleware($permiso('Registrar'))->name('create');
        Route::post('/', 'store')->middleware($permiso('Registrar'))->name('store');


        if ($show) {
            Route::get($ruta, 'show')->middleware($permiso('Consultar'))->name('show');
        }


        Route::get("$ruta/edit", 'edit')->middleware($permiso('Editar'))->name('edit');
        Route::match(['put', 'patch'], $ruta, 'update')->middleware($permiso('Editar'))->name('update');


        if ($borrar) {
            Route::delete($ruta, 'destroy')->middleware($permiso($borrar))->name('destroy');
        }
    });
};


// Pública
Route::get('/', [AccesoController::class, 'inicio'])->name('acceso.inicio');


// Todo lo demás requiere sesión, correo verificado y cuenta activa
Route::middleware(['auth', 'verified', 'activa'])->group(function () use ($crud) {


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // Tutor (solo rol Tutor): consulta la boleta en pantalla, sin descarga de PDF
    Route::prefix('tutor')->middleware('rol:Tutor')->group(function () {
        Route::get('foro', [ForoTutorController::class, 'index'])->name('tutor.foro.index');


        Route::get('solicitudes', [SolicitudTutorController::class, 'index'])->name('tutor.solicitudes.index');
        Route::post('solicitudes', [SolicitudTutorController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('tutor.solicitudes.store');
        Route::post('solicitudes/{solicitud}/reenviar', [SolicitudTutorController::class, 'reenviar'])
            ->middleware('throttle:10,1')
            ->name('tutor.solicitudes.reenviar');


        Route::get('hijos/{alumno}/boleta', [BoletaTutorController::class, 'show'])->name('tutor.boleta.show');
    });


    // Docente (solo rol Docente)
    Route::prefix('docente')->middleware('rol:Docente')->group(function () {
        Route::controller(SolicitudDocenteController::class)->group(function () {
            Route::get('solicitudes', 'index')->name('docente.solicitudes.index');
            Route::post('solicitudes/{solicitud}/aprobar', 'aprobar')->name('docente.solicitudes.aprobar');
            Route::post('solicitudes/{solicitud}/rechazar', 'rechazar')->name('docente.solicitudes.rechazar');
            Route::post('solicitudes/{solicitud}/reabrir', 'reabrir')->name('docente.solicitudes.reabrir');
        });


        Route::controller(GrupoDocenteController::class)->group(function () {
            Route::get('grupos', 'index')->name('docente.grupos.index');
            Route::get('grupos/{grupo}', 'show')->name('docente.grupos.show');
        });


        Route::controller(AlumnoDocenteController::class)->prefix('grupos/{grupo}/alumnos')->group(function () {
            Route::get('create', 'create')->name('docente.alumnos.create');
            Route::post('/', 'store')->middleware('throttle:30,1')->name('docente.alumnos.store');
            Route::get('{alumno}/edit', 'edit')->name('docente.alumnos.edit');
            Route::match(['put', 'patch'], '{alumno}', 'update')->name('docente.alumnos.update');
            Route::patch('{alumno}/estado', 'estado')->name('docente.alumnos.estado');
        });


        // Boleta en PDF: solo la descarga el docente (para impresión y firma presencial)
        Route::get('grupos/{grupo}/alumnos/{alumno}/boleta', [BoletaDocenteController::class, 'pdf'])
            ->name('docente.boleta.pdf');


        Route::controller(ForoDocenteController::class)->group(function () {
            Route::get('foro', 'index')->name('docente.foro.index');
            Route::get('foro/create', 'create')->name('docente.foro.create');
            Route::post('foro', 'store')->middleware('throttle:20,1')->name('docente.foro.store');
            Route::get('foro/{comunicado}/edit', 'edit')->name('docente.foro.edit');
            Route::match(['put', 'patch'], 'foro/{comunicado}', 'update')->middleware('throttle:20,1')->name('docente.foro.update');
            Route::delete('foro/{comunicado}', 'destroy')->middleware('throttle:20,1')->name('docente.foro.destroy');
        });


        Route::controller(CalificacionDocenteController::class)->group(function () {
            Route::get('calificaciones', 'index')->name('docente.calificaciones.index');
            Route::post('calificaciones', 'guardar')->name('docente.calificaciones.guardar');
        });
    });


    // Mi cuenta
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/password', [ProfileController::class, 'password'])->name('profile.password');


    // Roles (catálogo de solo consulta; los permisos se definen en RolPermisoSeeder)
    Route::get('roles', [RolController::class, 'index'])
        ->middleware('permiso:Roles,Consultar')
        ->name('roles.index');


    // Catálogos: uri, controlador, módulo, parámetro, show, permiso para eliminar
    $crud('usuarios', UsuarioController::class, 'Usuarios', 'usuario', borrar: 'Activar/Inactivar');
    $crud('grupos', GrupoController::class, 'Grupos', 'grupo');
    $crud('asignaturas', AsignaturaController::class, 'Asignaturas', 'asignatura', borrar: 'Eliminar');
    $crud('alumnos', AlumnoController::class, 'Alumnos', 'alumno');


    // Periodos escolares: sin eliminar, porque conservan las calificaciones
    $crud('periodos-escolares', PeriodoEscolarController::class, 'Periodos escolares', 'periodoEscolar', show: true);


    // Tutores y alumnos: consulta, registro, edición e inactivación
    $crud('tutor-alumnos', TutorAlumnoController::class, 'Tutores y alumnos', 'id', show: true, borrar: 'Activar/Inactivar');


    // Asignación de materias a docentes
    $crud('asignaciones-docentes', AsignacionDocenteAsignaturaController::class, 'Asignación de materias', 'id', show: true, borrar: 'Activar/Inactivar');
});


require __DIR__ . '/auth.php';