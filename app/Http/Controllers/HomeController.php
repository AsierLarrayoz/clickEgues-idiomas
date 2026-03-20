<?php

namespace App\Http\Controllers;

use App\Models\CajasHome;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $accesos = CajasHome::where('is_active', true)
            ->orderBy('orden', 'asc')
            ->get();
        // Simulamos unas noticias de prueba para maquetar la Home
        $noticias = [
            [
                'id' => 1,
                'titulo' => 'Nuevas ayudas para asociaciones locales',
                'resumen' => 'El Ayuntamiento aprueba una partida de 50.000€ para fomentar la actividad ciudadana en el Valle.',
                'fecha' => '09 Mar, 2026',
                'imagen' => 'assets/media/stock/600x400/img-1.jpg' // Ruta estándar de Metronic
            ],
            [
                'id' => 2,
                'titulo' => 'Renovación del polideportivo municipal',
                'resumen' => 'Las obras de mejora de las instalaciones deportivas finalizarán el próximo mes de mayo.',
                'fecha' => '05 Mar, 2026',
                'imagen' => 'assets/media/stock/600x400/img-2.jpg'
            ],
            [
                'id' => 3,
                'titulo' => 'Apertura de presupuestos participativos',
                'resumen' => 'Ya puedes votar en la plataforma los proyectos que quieres para tu barrio este año.',
                'fecha' => '01 Mar, 2026',
                'imagen' => 'assets/media/stock/600x400/img-3.jpg'
            ]
        ];

        return view('home.index', compact('accesos', 'noticias'));
    }

    public function showNoticia($id)
    {
        // Más adelante aquí buscaremos la noticia en la BD: Noticia::findOrFail($id);
        return view('noticia', compact('id')); // De momento solo cargaría una vista básica
    }
}
