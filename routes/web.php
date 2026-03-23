<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ConfiguracionHomeController;
use App\Http\Controllers\Admin\ConfiguracionIncidenciasController;
use App\Http\Controllers\Incidencias\IncidenciaController;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ConfiguracionUsuarioController;
use App\Http\Controllers\Admin\ConfiguracionAsociacionesController;
use App\Http\Controllers\Admin\ConfiguracionZonasController;
use App\Http\Controllers\Admin\GestorIncidenciasController;
use App\Http\Controllers\Admin\RolePermisoController;
use App\Http\Controllers\Admin\ConfiguracionDepartamentosController;
use App\Http\Controllers\Admin\ConfiguracionEspaciosController;
use App\Http\Controllers\Admin\ConfiguracionProcesosController;
use App\Http\Controllers\Procesos\ParticipacionController;
use App\Http\Controllers\Admin\EstadisticasProcesosController;
use App\Http\Controllers\Reservas\ReservaController;
use App\Http\Controllers\Admin\TraduccionesController;
use App\Http\Controllers\Admin\ConfiguracionBloqueosController;

use Illuminate\Support\Facades\App;


Route::get('/idioma/{locale}', function ($locale) {
    // Verificamos que solo puedan meter 'es' o 'eu'
    if (in_array($locale, ['es', 'eu'])) {
        Session::put('locale', $locale); // Guardamos la elección en su sesión
    }
    return redirect()->back(); // Lo devolvemos a la página en la que estaba
})->name('idioma.cambiar');
/*
|--------------------------------------------------------------------------
| NIVEL 1: ABIERTO (Invitados y Logueados)
|--------------------------------------------------------------------------
| Esta es la "Home de la App". Todo el mundo puede ver las noticias 
| y los enlaces rápidos sin necesidad de identificarse.
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/noticias/{id}', [HomeController::class, 'showNoticia'])->name('noticias.show');
Route::get('lang/{lang}', [LocaleController::class, 'update'])->name('locale.update');

// Portal de Participación Ciudadana
Route::prefix('participacion')->name('participacion.')->group(function () {

    Route::get('/', [ParticipacionController::class, 'index'])->name('index');
    Route::get('/{proceso}', [ParticipacionController::class, 'show'])->name('show');
    Route::get('/{proceso}/opcion/{opcion}', [ParticipacionController::class, 'showOpcion'])->name('opcion.show');

    Route::middleware('auth')->group(function () {

        Route::post('/{proceso}/opcion/{opcion}/comentar', [ParticipacionController::class, 'storeComentario'])
            ->name('opcion.comentar');

        Route::post('/{proceso}/proponer', [ParticipacionController::class, 'storePropuesta'])
            ->name('proponer');
        Route::post('/{proceso}/opcion/{opcion}/votar', [ParticipacionController::class, 'votar'])
            ->name('opcion.votar');
    });
});

/*
|--------------------------------------------------------------------------
| RUTAS DE AUTENTICACIÓN (Solo para quienes NO han hecho login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register']);
});


/*
|--------------------------------------------------------------------------
|  NIVEL 2: REGISTRADO NO VERIFICADO (Funciones Básicas)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::prefix('incidencias')->name('incidencias.')->group(function () {
        Route::get('/reportar', [IncidenciaController::class, 'create'])->name('create');
        Route::post('/reportar', [IncidenciaController::class, 'store'])->name('store');
        Route::get('/mis-incidencias', [IncidenciaController::class, 'misIncidencias'])->name('mis_incidencias');
        Route::get('/mis-incidencias/{incidencia}', [IncidenciaController::class, 'show'])->name('mis_incidencias.show');
    });


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    /*
    |--------------------------------------------------------------------------
    | ZONA COMPARTIDA: GESTIÓN DE ASOCIACIONES
    | Admins y Responsables (Ciudadanos) entran por aquí. El controlador decide qué ven.
    |--------------------------------------------------------------------------
    */
    Route::prefix('gestion-asociaciones')->name('admin.asociaciones.')->group(function () {
        Route::get('/', [ConfiguracionAsociacionesController::class, 'index'])->name('index');
        Route::put('/{asociacion}', [ConfiguracionAsociacionesController::class, 'update'])->name('update');
        Route::get('/{asociacion}/solicitudes', [ConfiguracionAsociacionesController::class, 'solicitudes'])->name('solicitudes');
        Route::patch('/{asociacion}/solicitudes/{user}', [ConfiguracionAsociacionesController::class, 'updateSolicitud'])->name('solicitudes.update');
    });

    /*
    |--------------------------------------------------------------------------
    |  NIVEL 3: REGISTRADO VERIFICADO (Mayores de edad)
    |--------------------------------------------------------------------------
    */
    Route::prefix('reservas')->name('reservas.')->group(function () {
        Route::get('/espacios', [ReservaController::class, 'index'])->name('espacios.index');
        Route::get('/espacios/{espacio}/calendario', [ReservaController::class, 'calendario'])->name('espacios.calendario');
        Route::get('/espacios/{espacio}/eventos', [ReservaController::class, 'eventos'])->name('espacios.eventos');
        Route::post('/reservas/{espacio}', [ReservaController::class, 'store'])->name('store');
        Route::get('/{espacio}/disponibilidad', [ReservaController::class, 'disponibilidad'])->name('disponibilidad');
        Route::get('/mis-reservas', [\App\Http\Controllers\Reservas\ReservaController::class, 'misReservas'])->name('mis_reservas');
        Route::put('/reservas/{reserva}', [\App\Http\Controllers\Reservas\ReservaController::class, 'update'])->name('update');
        Route::delete('/reservas/{reserva}', [\App\Http\Controllers\Reservas\ReservaController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | NIVEL 4: ADMINISTRACIÓN Y TÉCNICOS (Backoffice)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth', 'role:super-admin|tecnico'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::prefix('gestor-incidencias')->name('gestor-incidencias.')->middleware(['auth', 'role:super-admin|tecnico'])->group(function () {
            Route::get('/', [GestorIncidenciasController::class, 'index'])->name('index');
            Route::get('/historial', [GestorIncidenciasController::class, 'historial'])->name('historial');
            Route::get('/{id}', [GestorIncidenciasController::class, 'show'])->name('show');
            Route::post('/{id}/status', [GestorIncidenciasController::class, 'updateStatus'])->name('update_status');
        });
        Route::get('/traducciones-pendientes', [TraduccionesController::class, 'index'])->name('traducciones.index');
        Route::post('/traducciones-pendientes/guardar', [TraduccionesController::class, 'guardarAjax'])->name('traducciones.guardar');

        // --- GRUPO: CONFIGURACIÓN GLOBAL DEL SISTEMA ---
        // Solo accesible para super-admin (añadimos el middleware específico aquí)
        Route::middleware('role:super-admin')->prefix('configuracion')->name('configuracion.')->group(function () {


            // 1. Configuración de la Home (Cajas)
            Route::get('/home', [ConfiguracionHomeController::class, 'index'])->name('home.index');
            Route::post('/home/update', [ConfiguracionHomeController::class, 'update'])->name('home.update');

            // 2. Configuración de Incidencias Urbanas
            Route::prefix('incidencias')->name('incidencias.')->group(function () {
                // Vista principal con las 3 pestañas
                Route::get('/', [ConfiguracionIncidenciasController::class, 'index'])->name('index');

                // Rutas para los modales
                Route::post('/categoria', [ConfiguracionIncidenciasController::class, 'storeCategoria'])->name('categoria.store');
                Route::post('/estado', [ConfiguracionIncidenciasController::class, 'storeEstado'])->name('estado.store');
                Route::post('/urgencia', [ConfiguracionIncidenciasController::class, 'storeUrgencia'])->name('urgencia.store');
                Route::put('/categorias/{categoria}', [ConfiguracionIncidenciasController::class, 'updateCategoria'])->name('categoria.update');
                Route::put('/estados/{estado}', [ConfiguracionIncidenciasController::class, 'updateEstado'])->name('estado.update');
                Route::put('/urgencias/{urgencia}', [ConfiguracionIncidenciasController::class, 'updateUrgencia'])->name('urgencia.update');
                Route::delete('/categorias/{categoria}', [ConfiguracionIncidenciasController::class, 'destroyCategoria'])->name('categoria.destroy');
                Route::delete('/estados/{estado}', [ConfiguracionIncidenciasController::class, 'destroyEstado'])->name('estado.destroy');
                Route::delete('/urgencias/{urgencia}', [ConfiguracionIncidenciasController::class, 'destroyUrgencia'])->name('urgencia.destroy');
            });
            Route::prefix('zonas')->name('zonas.')->group(function () {
                Route::get('/', [ConfiguracionZonasController::class, 'index'])->name('index');
                Route::post('/', [ConfiguracionZonasController::class, 'store'])->name('store');
                Route::put('/{zona}', [ConfiguracionZonasController::class, 'update'])->name('update');
                Route::delete('/{zona}', [ConfiguracionZonasController::class, 'destroy'])->name('destroy');
            });
            Route::prefix('usuarios')->name('usuarios.')->group(function () {
                Route::get('/', [ConfiguracionUsuarioController::class, 'index'])->name('index');
                Route::put('/{id}/update-role', [ConfiguracionUsuarioController::class, 'updateRole'])->name('update-role');
                Route::put('/{usuario}/access', [ConfiguracionUsuarioController::class, 'updateAccess'])->name('update-access');
                Route::get('/roles-permisos', [RolePermisoController::class, 'index'])->name('roles.index');
                Route::post('/roles', [RolePermisoController::class, 'storeRole'])->name('roles.store');
                Route::post('/permisos', [RolePermisoController::class, 'storePermission'])->name('permissions.store');
                Route::put('/roles/{role}/sync', [RolePermisoController::class, 'syncPermissions'])->name('roles.sync');
            });
            Route::prefix('asociaciones')->name('asociaciones.')->group(function () {
                Route::post('/', [ConfiguracionAsociacionesController::class, 'store'])->name('store');
                Route::delete('/{id}', [ConfiguracionAsociacionesController::class, 'destroy'])->name('destroy');
            });
            Route::prefix('departamentos')->name('departamentos.')->group(function () {
                Route::get('/', [ConfiguracionDepartamentosController::class, 'index'])->name('index');
                Route::post('/', [ConfiguracionDepartamentosController::class, 'store'])->name('store');

                Route::put('/{departamento}', [ConfiguracionDepartamentosController::class, 'update'])->name('update');
                Route::delete('/{departamento}', [ConfiguracionDepartamentosController::class, 'destroy'])->name('destroy');

                Route::post('/{departamento}/anadir-trabajador', [ConfiguracionDepartamentosController::class, 'añadirTrabajador'])
                    ->name('añadirTrabajador');

                Route::delete('/{departamento}/eliminar-trabajador/{userId}', [ConfiguracionDepartamentosController::class, 'eliminarTrabajador'])
                    ->name('eliminarTrabajador');
            });
            Route::prefix('espacios')->name('espacios.')->group(function () {
                // CRUD Básico de espacios
                Route::get('/', [ConfiguracionEspaciosController::class, 'index'])->name('index');
                Route::post('/', [ConfiguracionEspaciosController::class, 'store'])->name('store');
                Route::put('/{espacio}', [ConfiguracionEspaciosController::class, 'update'])->name('update');
                Route::delete('/{espacio}', [ConfiguracionEspaciosController::class, 'destroy'])->name('destroy');

                // Calendario del espacio
                Route::get('/{espacio}/calendario', [ConfiguracionEspaciosController::class, 'calendario'])->name('calendario');
                Route::get('/{espacio}/eventos', [ConfiguracionEspaciosController::class, 'eventos'])->name('eventos');

                // Horarios (Reglas de apertura)
                Route::post('/{espacio}/horarios', [ConfiguracionEspaciosController::class, 'storeHorario'])->name('horarios.store');
                Route::put('/horarios/{horario}', [ConfiguracionEspaciosController::class, 'updateHorario'])->name('horarios.update');
                Route::delete('/horarios/{horario}', [ConfiguracionEspaciosController::class, 'destroyHorario'])->name('horarios.destroy');
            });
            Route::resource('bloqueos', ConfiguracionBloqueosController::class)->except(['show', 'create', 'edit']);

            Route::prefix('participacion')->name('participacion.')->group(function () {
                Route::resource('procesos', ConfiguracionProcesosController::class);
                // --- NUEVAS RUTAS PARA GESTIÓN DE OPCIONES / PROPUESTAS ---
                Route::get('procesos/{proceso}/opciones', [ConfiguracionProcesosController::class, 'opciones'])
                    ->name('procesos.opciones');
                Route::post('procesos/{proceso}/opciones', [ConfiguracionProcesosController::class, 'guardarOpcion'])
                    ->name('procesos.opciones.store');
                Route::post('procesos/{proceso}/opciones/reordenar', [ConfiguracionProcesosController::class, 'reordenarOpciones'])
                    ->name('procesos.opciones.reordenar');
                Route::delete('procesos/{proceso}/opciones/{opcion}', [ConfiguracionProcesosController::class, 'destroyOpcion'])
                    ->name('procesos.opciones.destroy');
                Route::put('procesos/{proceso}/opciones/{opcion}/validar', [ConfiguracionProcesosController::class, 'validarOpcion'])
                    ->name('procesos.opciones.validar');
                Route::put('procesos/{proceso}/opciones/{opcion}', [ConfiguracionProcesosController::class, 'updateOpcion'])
                    ->name('procesos.opciones.update');
                Route::get('/procesos/estadisticas', [EstadisticasProcesosController::class, 'global'])
                    ->name('procesos.estadisticas.global');
                Route::get('/procesos/{proceso}/estadisticas', [EstadisticasProcesosController::class, 'proceso'])
                    ->name('procesos.estadisticas.proceso');
            });

            // Centro de Traducciones Pendientes


            // (Aquí irán en el futuro la configuración de reservas, zonas GIS, etc.)
        });
    });
});
