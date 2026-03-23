<?php

use Illuminate\Support\Facades\Route;

use App\Modulos\Procesos\Controllers\ParticipacionController;
use App\Modulos\Procesos\Controllers\ConfiguracionProcesosController;
use App\Modulos\Procesos\Controllers\EstadisticasProcesosController;

Route::middleware(['web'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PARTE 1: CIUDADANOS (Portal Público)
    |--------------------------------------------------------------------------
    */
    Route::prefix('participacion')->name('participacion.')->group(function () {

        // Rutas que CUALQUIERA puede ver (incluso sin login)
        Route::get('/', [ParticipacionController::class, 'index'])->name('index');
        Route::get('/{proceso}', [ParticipacionController::class, 'show'])->name('show');
        Route::get('/{proceso}/opcion/{opcion}', [ParticipacionController::class, 'showOpcion'])->name('opcion.show');

        // Rutas que requieren LOGIN (para votar, comentar o proponer)
        Route::middleware('auth')->group(function () {
            Route::post('/{proceso}/opcion/{opcion}/comentar', [ParticipacionController::class, 'storeComentario'])->name('opcion.comentar');
            Route::post('/{proceso}/proponer', [ParticipacionController::class, 'storePropuesta'])->name('proponer');
            Route::post('/{proceso}/opcion/{opcion}/votar', [ParticipacionController::class, 'votar'])->name('opcion.votar');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | PARTE 2: ADMINISTRACIÓN (Backoffice)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth', 'role:super-admin'])->prefix('admin/configuracion/participacion')->name('admin.configuracion.participacion.')->group(function () {

        Route::get('/procesos/estadisticas', [EstadisticasProcesosController::class, 'global'])->name('procesos.estadisticas.global');
        Route::get('/procesos/{proceso}/estadisticas', [EstadisticasProcesosController::class, 'proceso'])->name('procesos.estadisticas.proceso');

        // El CRUD principal de los Procesos
        Route::resource('procesos', ConfiguracionProcesosController::class);

        // Gestión de las opciones/propuestas dentro de un proceso
        Route::get('procesos/{proceso}/opciones', [ConfiguracionProcesosController::class, 'opciones'])->name('procesos.opciones');
        Route::post('procesos/{proceso}/opciones', [ConfiguracionProcesosController::class, 'guardarOpcion'])->name('procesos.opciones.store');
        Route::post('procesos/{proceso}/opciones/reordenar', [ConfiguracionProcesosController::class, 'reordenarOpciones'])->name('procesos.opciones.reordenar');
        Route::delete('procesos/{proceso}/opciones/{opcion}', [ConfiguracionProcesosController::class, 'destroyOpcion'])->name('procesos.opciones.destroy');
        Route::put('procesos/{proceso}/opciones/{opcion}/validar', [ConfiguracionProcesosController::class, 'validarOpcion'])->name('procesos.opciones.validar');
        Route::put('procesos/{proceso}/opciones/{opcion}', [ConfiguracionProcesosController::class, 'updateOpcion'])->name('procesos.opciones.update');
    });
});
