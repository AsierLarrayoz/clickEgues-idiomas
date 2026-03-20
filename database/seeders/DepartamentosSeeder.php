<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DepartamentosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $departamentos = [
            [
                'nombre' => json_encode([
                    'es' => 'Urbanismo, Obras y Servicios',
                    'eu' => 'Hirigintza, Obrak eta Zerbitzuak'
                ]),
                'email' => 'urbanismo@egues.es',
            ],
            [
                'nombre' => json_encode([
                    'es' => 'Servicios Sociales',
                    'eu' => 'Gizarte Zerbitzuak'
                ]),
                'email' => 'ssb@egues.es',
            ],
            [
                'nombre' => json_encode([
                    'es' => 'Cultura y Fiestas',
                    'eu' => 'Kultura eta Jaiak'
                ]),
                'email' => 'cultura@egues.es',
            ],
            [
                'nombre' => json_encode([
                    'es' => 'Deportes',
                    'eu' => 'Kirolak'
                ]),
                'email' => 'deportes@egues.es',
            ],
            [
                'nombre' => json_encode([
                    'es' => 'Atención Ciudadana (OAC)',
                    'eu' => 'Herritarrentzako Arreta (HAZ)'
                ]),
                'email' => 'oac@egues.es',
            ],
            [
                'nombre' => json_encode([
                    'es' => 'Igualdad',
                    'eu' => 'Berdintasuna'
                ]),
                'email' => 'igualdad@egues.es',
            ],
            [
                'nombre' => json_encode([
                    'es' => 'Medio Ambiente y Sostenibilidad',
                    'eu' => 'Ingurumena eta Iraunkortasuna'
                ]),
                'email' => 'medioambiente@egues.es',
            ],
            [
                'nombre' => json_encode([
                    'es' => 'Policía Municipal',
                    'eu' => 'Udaltzaingoa'
                ]),
                'email' => 'policia@egues.es',
            ],
            [
                'nombre' => json_encode([
                    'es' => 'Educación y Juventud',
                    'eu' => 'Hezkuntza eta Gazteria'
                ]),
                'email' => 'educacion@egues.es',
            ],
        ];

        // Insertamos los departamentos
        foreach ($departamentos as $depto) {
            DB::table('departamentos')->insert([
                'nombre' => $depto['nombre'],
                'email' => $depto['email'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
