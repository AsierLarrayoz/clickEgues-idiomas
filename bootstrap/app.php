<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(app_path('Modulos/Departamentos/Routes/web.php'));
            Route::middleware('web')
                ->group(app_path('Modulos/Asociaciones/Routes/web.php'));
            Route::middleware('web')
                ->group(app_path('Modulos/Incidencias/Routes/web.php'));
            Route::middleware('web')
                ->group(app_path('Modulos/Reservas/Routes/web.php'));
            Route::middleware('web')
                ->group(app_path('Modulos/Zonas/Routes/web.php'));
            Route::middleware('web')
                ->group(app_path('Modulos/Procesos/Routes/web.php'));
            Route::middleware('web')
                ->group(app_path('Modulos/Usuarios/Routes/web.php'));
        },

    )
    ->withMiddleware(function (Middleware $middleware) {
        // Registramos los alias de los middlewares aquí
        $middleware->alias([
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'verified.citizen'   => \App\Http\Middleware\CiudadanoEstaVerificado::class,
        ]);
    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
