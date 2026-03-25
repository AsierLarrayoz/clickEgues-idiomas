<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MiPefilController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ConfiguracionHomeController;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\TextosLegalesController;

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




Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [MiPefilController::class, 'index'])->name('dashboard');

    Route::middleware(['auth', 'role:super-admin|tecnico'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');


        Route::get('/traducciones-pendientes', [TraduccionesController::class, 'index'])->name('traducciones.index');
        Route::post('/traducciones-pendientes/guardar', [TraduccionesController::class, 'guardarAjax'])->name('traducciones.guardar');


        Route::middleware('role:super-admin')->prefix('configuracion')->name('configuracion.')->group(function () {

            Route::get('/home', [ConfiguracionHomeController::class, 'index'])->name('home.index');
            Route::post('/home/update', [ConfiguracionHomeController::class, 'update'])->name('home.update');
            Route::get('/textos-legales', [TextosLegalesController::class, 'index'])->name('textos-legales.index');
            Route::post('/textos-legales/store', [TextosLegalesController::class, 'store'])->name('textos-legales.store');
            Route::put('/textos-legales/{slug}/update', [TextosLegalesController::class, 'update'])->name('textos-legales.update');
            Route::delete('/textos-legales/{slug}/destroy', [TextosLegalesController::class, 'destroy'])->name('textos-legales.destroy');
            Route::get('/info/{slug}', [TextosLegalesController::class, 'mostrarTextoLegal'])
                ->name('textos_legales.show');
        });
    });
});
