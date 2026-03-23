<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Zonas\Controllers\ConfiguracionZonasController;

Route::middleware(['web', 'auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMINISTRACIÓN (Nivel 4) - Gestión GIS y Territorio
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:super-admin')->prefix('admin/configuracion/zonas')->name('admin.configuracion.zonas.')->group(function () {

        Route::get('/', [ConfiguracionZonasController::class, 'index'])->name('index');
        Route::post('/', [ConfiguracionZonasController::class, 'store'])->name('store');
        Route::put('/{zona}', [ConfiguracionZonasController::class, 'update'])->name('update');
        Route::delete('/{zona}', [ConfiguracionZonasController::class, 'destroy'])->name('destroy');
    });
});
