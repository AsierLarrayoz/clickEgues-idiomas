<?php

namespace Database\Seeders;

use App\Models\CajasHome;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CajasHomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $cajas = [
            [
                'slug' => 'incidencias',
                'titulo' => ['es' => 'Incidencias Urbanas', 'eu' => 'Hiriko Intzidentziak'],
                'descripcion' => ['es' => 'Informa sobre baches, farolas o limpieza.', 'eu' => 'Zuloen, farolen edo garbitasunaren berri eman.'],
                'icono' => 'ki-outline ki-flag',
                'ruta_url' => 'incidencias.create',
                'orden' => 1
            ],
            [
                'slug' => 'reservas',
                'titulo' => ['es' => 'Reservas de Espacios', 'eu' => 'Guneen Erreserbak'],
                'descripcion' => ['es' => 'Reserva pistas de tenis, salas o centros.', 'eu' => 'Tenis pistak, aretoak edo zentroak erreserbatu.'],
                'icono' => 'ki-outline ki-calendar',
                'ruta_url' => 'reservas.index',
                'orden' => 2
            ],
            [
                'slug' => 'participacion',
                'titulo' => ['es' => 'Participación', 'eu' => 'Partaidetza'],
                'descripcion' => ['es' => 'Vota y participa en los presupuestos.', 'eu' => 'Bozkatu eta aurrekontuetan parte hartu.'],
                'icono' => 'ki-outline ki-messages',
                'ruta_url' => 'participacion.index',
                'orden' => 3
            ],
        ];

        foreach ($cajas as $caja) {
            \App\Models\CajasHome::updateOrCreate(['slug' => $caja['slug']], [
                'titulo' => $caja['titulo'],
                'descripcion' => $caja['descripcion'],
                'icono' => $caja['icono'],
                'ruta_url' => $caja['ruta_url'],
                'orden' => $caja['orden'],
                'is_active' => true
            ]);
        }
    }
}
