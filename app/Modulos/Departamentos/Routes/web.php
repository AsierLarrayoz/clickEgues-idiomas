<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Departamentos\Controllers\ConfiguracionDepartamentosController;

Route::middleware(['web', 'auth'])->group(function () {

    Route::prefix('admin/configuracion/departamentos')->name('admin.configuracion.departamentos.')->group(function () {

        Route::get('/', [ConfiguracionDepartamentosController::class, 'index'])->name('index');
        Route::post('/', [ConfiguracionDepartamentosController::class, 'store'])->name('store');

        Route::put('/{departamento}', [ConfiguracionDepartamentosController::class, 'update'])->name('update');
        Route::delete('/{departamento}', [ConfiguracionDepartamentosController::class, 'destroy'])->name('destroy');

        Route::post('/{departamento}/anadir-trabajador', [ConfiguracionDepartamentosController::class, 'añadirTrabajador'])
            ->name('añadirTrabajador');

        Route::delete('/{departamento}/eliminar-trabajador/{userId}', [ConfiguracionDepartamentosController::class, 'eliminarTrabajador'])
            ->name('eliminarTrabajador');
    });
});
