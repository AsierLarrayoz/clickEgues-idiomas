<?php

use Illuminate\Support\Facades\Route;

use App\Modulos\Incidencias\Controllers\IncidenciaController;
use App\Modulos\Incidencias\Controllers\GestorIncidenciasController;
use App\Modulos\Incidencias\Controllers\ConfiguracionIncidenciasController;

Route::middleware(['web', 'auth'])->group(function () {

    /* --- PARTE 1: EL CIUDADANO (Reportar y Mis Incidencias) --- */
    Route::prefix('incidencias')->name('incidencias.')->group(function () {
        Route::get('/reportar', [IncidenciaController::class, 'create'])->name('create');
        Route::post('/reportar', [IncidenciaController::class, 'store'])->name('store');
        Route::get('/mis-incidencias', [IncidenciaController::class, 'misIncidencias'])->name('mis_incidencias');
        Route::get('/mis-incidencias/{incidencia}', [IncidenciaController::class, 'show'])->name('mis_incidencias.show');
    });

    /* --- PARTE 2: EL GESTOR / TÉCNICO (Backoffice) --- */
    Route::middleware('role:super-admin|tecnico')->prefix('admin/gestor-incidencias')->name('admin.gestor-incidencias.')->group(function () {
        Route::get('/', [GestorIncidenciasController::class, 'index'])->name('index');
        Route::get('/historial', [GestorIncidenciasController::class, 'historial'])->name('historial');
        Route::get('/{id}', [GestorIncidenciasController::class, 'show'])->name('show');
        Route::post('/{id}/status', [GestorIncidenciasController::class, 'updateStatus'])->name('update_status');
    });

    /* --- PARTE 3: CONFIGURACIÓN MAESTRA (Categorías, Estados...) --- */
    Route::middleware('role:super-admin')->prefix('admin/configuracion/incidencias')->name('admin.configuracion.incidencias.')->group(function () {
        Route::get('/', [ConfiguracionIncidenciasController::class, 'index'])->name('index');

        // Rutas de Categorías
        Route::post('/categoria', [ConfiguracionIncidenciasController::class, 'storeCategoria'])->name('categoria.store');
        Route::put('/categorias/{categoria}', [ConfiguracionIncidenciasController::class, 'updateCategoria'])->name('categoria.update');
        Route::delete('/categorias/{categoria}', [ConfiguracionIncidenciasController::class, 'destroyCategoria'])->name('categoria.destroy');

        // Rutas de Estados
        Route::post('/estado', [ConfiguracionIncidenciasController::class, 'storeEstado'])->name('estado.store');
        Route::put('/estados/{estado}', [ConfiguracionIncidenciasController::class, 'updateEstado'])->name('estado.update');
        Route::delete('/estados/{estado}', [ConfiguracionIncidenciasController::class, 'destroyEstado'])->name('estado.destroy'); // <-- Faltaba esta

        // Rutas de Urgencias
        Route::post('/urgencia', [ConfiguracionIncidenciasController::class, 'storeUrgencia'])->name('urgencia.store');
        Route::put('/urgencias/{urgencia}', [ConfiguracionIncidenciasController::class, 'updateUrgencia'])->name('urgencia.update'); // <-- Faltaba esta
        Route::delete('/urgencias/{urgencia}', [ConfiguracionIncidenciasController::class, 'destroyUrgencia'])->name('urgencia.destroy'); // <-- Faltaba esta
    });
});
