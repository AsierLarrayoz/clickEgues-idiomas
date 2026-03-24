<?php

use Illuminate\Support\Facades\Route;
use App\Modulos\Reservas\Controllers\ReservaController;
use App\Modulos\Reservas\Controllers\ConfiguracionEspaciosController;
use App\Modulos\Reservas\Controllers\ConfiguracionBloqueosController;

Route::middleware(['web', 'auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | CIUDADANOS (Nivel 3) - Front de Reservas
    |--------------------------------------------------------------------------
    */
    Route::prefix('reservas')->name('reservas.')->group(function () {
        Route::get('/espacios', [ReservaController::class, 'index'])->name('espacios.index');
        Route::get('/espacios/{espacio}/calendario', [ReservaController::class, 'calendario'])->name('espacios.calendario');
        Route::get('/espacios/{espacio}/eventos', [ReservaController::class, 'eventos'])->name('espacios.eventos');
        Route::get('/{espacio}/disponibilidad', [ReservaController::class, 'disponibilidad'])->name('disponibilidad');

        Route::post('/reservas/{espacio}', [ReservaController::class, 'store'])->name('store');
        Route::get('/mis-reservas', [ReservaController::class, 'misReservas'])->name('mis_reservas');
        Route::put('/reservas/{reserva}', [ReservaController::class, 'update'])->name('update');
        Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMINISTRADORES (Nivel 4) - Backoffice de Espacios
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:super-admin')->prefix('admin/reservas')->name('admin.reservas.')->group(function () {

        // Gestión de Espacios y sus Horarios
        Route::prefix('espacios')->name('espacios.')->group(function () {
            Route::get('/', [ConfiguracionEspaciosController::class, 'index'])->name('index');
            Route::post('/', [ConfiguracionEspaciosController::class, 'store'])->name('store');
            Route::put('/{espacio}', [ConfiguracionEspaciosController::class, 'update'])->name('update');
            Route::delete('/{espacio}', [ConfiguracionEspaciosController::class, 'destroy'])->name('destroy');

            // Calendario y Reglas del espacio
            Route::get('/{espacio}/calendario', [ConfiguracionEspaciosController::class, 'calendario'])->name('calendario');
            Route::get('/{espacio}/eventos', [ConfiguracionEspaciosController::class, 'eventos'])->name('eventos');
            Route::post('/{espacio}/horarios', [ConfiguracionEspaciosController::class, 'storeHorario'])->name('horarios.store');
            Route::put('/horarios/{horario}', [ConfiguracionEspaciosController::class, 'updateHorario'])->name('horarios.update');
            Route::delete('/horarios/{horario}', [ConfiguracionEspaciosController::class, 'destroyHorario'])->name('horarios.destroy');
            Route::post('/{espacio}/bloqueos', [ConfiguracionEspaciosController::class, 'storeBloqueo'])->name('bloqueos.store');
            Route::put('/bloqueos/{bloqueo}', [ConfiguracionEspaciosController::class, 'updateBloqueo'])->name('bloqueos.update');
            Route::delete('/bloqueos/{bloqueo}', [ConfiguracionEspaciosController::class, 'destroyBloqueo'])->name('bloqueos.destroy');
        });

        // Gestión de Bloqueos (Cierres por festivos, obras...)
        Route::resource('bloqueos', ConfiguracionBloqueosController::class)->except(['show', 'create', 'edit']);
    });
});
