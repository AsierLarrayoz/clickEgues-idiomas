<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Asociaciones\Controllers\ConfiguracionAsociacionesController;

Route::middleware(['web', 'auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ZONA COMPARTIDA: GESTIÓN DE ASOCIACIONES (Nivel 2)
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
    | CONFIGURACIÓN GLOBAL (Solo Super-Admin - Nivel 4)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:super-admin')->prefix('admin/configuracion/asociaciones')->name('admin.configuracion.asociaciones.')->group(function () {
        Route::post('/', [ConfiguracionAsociacionesController::class, 'store'])->name('store');
        Route::delete('/{id}', [ConfiguracionAsociacionesController::class, 'destroy'])->name('destroy');
    });
});
