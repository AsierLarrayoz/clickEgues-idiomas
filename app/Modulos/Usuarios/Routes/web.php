<?php

use Illuminate\Support\Facades\Route;

use App\Modulos\Usuarios\Controllers\AuthController;
use App\Modulos\Usuarios\Controllers\ConfiguracionUsuarioController;
use App\Modulos\Usuarios\Controllers\RolePermisoController;

/*
|--------------------------------------------------------------------------
| PARTE 1: AUTENTICACIÓN (Login, Registro, Logout)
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
});

/*
|--------------------------------------------------------------------------
| PARTE 2: ADMINISTRACIÓN (Gestión de Usuarios, Roles y Permisos)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super-admin'])->prefix('admin/configuracion/usuarios')->name('admin.configuracion.usuarios.')->group(function () {

    // Gestión de Usuarios (Listado, accesos y cambio de rol rápido)
    Route::get('/', [ConfiguracionUsuarioController::class, 'index'])->name('index');
    Route::put('/{id}/update-role', [ConfiguracionUsuarioController::class, 'updateRole'])->name('update-role');
    Route::put('/{usuario}/access', [ConfiguracionUsuarioController::class, 'updateAccess'])->name('update-access');

    // Gestión de Roles y Permisos (Spatie)
    Route::get('/roles-permisos', [RolePermisoController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RolePermisoController::class, 'storeRole'])->name('roles.store');
    //Route::post('/permisos', [RolePermisoController::class, 'storePermission'])->name('permissions.store');
    Route::put('/roles/{role}/sync', [RolePermisoController::class, 'syncPermissions'])->name('roles.sync');
});
