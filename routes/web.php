<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ConfiguracionHomeController;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ConfiguracionUsuarioController;
use App\Http\Controllers\Admin\RolePermisoController;
use App\Http\Controllers\Admin\ConfiguracionProcesosController;
use App\Http\Controllers\Procesos\ParticipacionController;
use App\Http\Controllers\Admin\EstadisticasProcesosController;
use App\Http\Controllers\Admin\TraduccionesController;

Route::get('/idioma/{locale}', function ($locale) {
    // Verificamos que solo puedan meter 'es' o 'eu'
    if (in_array($locale, ['es', 'eu'])) {
        Session::put('locale', $locale); // Guardamos la elección en su sesión
    }
    return redirect()->back(); // Lo devolvemos a la página en la que estaba
})->name('idioma.cambiar');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/noticias/{id}', [HomeController::class, 'showNoticia'])->name('noticias.show');
Route::get('lang/{lang}', [LocaleController::class, 'update'])->name('locale.update');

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


Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['auth', 'role:super-admin|tecnico'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');


        Route::get('/traducciones-pendientes', [TraduccionesController::class, 'index'])->name('traducciones.index');
        Route::post('/traducciones-pendientes/guardar', [TraduccionesController::class, 'guardarAjax'])->name('traducciones.guardar');


        Route::middleware('role:super-admin')->prefix('configuracion')->name('configuracion.')->group(function () {


            // 1. Configuración de la Home (Cajas)
            Route::get('/home', [ConfiguracionHomeController::class, 'index'])->name('home.index');
            Route::post('/home/update', [ConfiguracionHomeController::class, 'update'])->name('home.update');

            // 2. Configuración de Incidencias Urbanas


            Route::prefix('usuarios')->name('usuarios.')->group(function () {
                Route::get('/', [ConfiguracionUsuarioController::class, 'index'])->name('index');
                Route::put('/{id}/update-role', [ConfiguracionUsuarioController::class, 'updateRole'])->name('update-role');
                Route::put('/{usuario}/access', [ConfiguracionUsuarioController::class, 'updateAccess'])->name('update-access');
                Route::get('/roles-permisos', [RolePermisoController::class, 'index'])->name('roles.index');
                Route::post('/roles', [RolePermisoController::class, 'storeRole'])->name('roles.store');
                Route::post('/permisos', [RolePermisoController::class, 'storePermission'])->name('permissions.store');
                Route::put('/roles/{role}/sync', [RolePermisoController::class, 'syncPermissions'])->name('roles.sync');
            });
        });
    });
});
