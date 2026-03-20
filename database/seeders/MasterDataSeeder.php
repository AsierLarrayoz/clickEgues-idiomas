<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Métodos de Verificación (KYC)
        DB::table('metodos_verificacion')->insert([
            [
                'codigo' => 'online_ocr',
                'nombre' => json_encode(['es' => 'Verificación Automática (App)', 'eu' => 'Egiaztapen Automatikoa (App)']),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'codigo' => 'manual_admin',
                'nombre' => json_encode(['es' => 'Verificación Presencial (Ayuntamiento)', 'eu' => 'Aurrez aurreko egiaztapena (Udala)']),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
        ]);

        // 2. Estados de Peticiones a Asociaciones
        DB::table('estados_asociacion_peticiones')->insert([
            ['codigo' => 'pendiente', 'nombre' => json_encode(['es' => 'Pendiente de revisión', 'eu' => 'Berrikusteko zain']), 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'aprobada', 'nombre' => json_encode(['es' => 'Aprobada', 'eu' => 'Onartua']), 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'rechazada', 'nombre' => json_encode(['es' => 'Rechazada', 'eu' => 'Ukatua']), 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 3. Tipos de Acceso a Espacios
        DB::table('tipos_acceso_espacios')->insert([
            ['codigo' => 'publico', 'nombre' => json_encode(['es' => 'Público General', 'eu' => 'Publiko orokorra']), 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'solo_asociaciones', 'nombre' => json_encode(['es' => 'Solo Asociaciones', 'eu' => 'Elkarteak bakarrik']), 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'asociacion_especifica', 'nombre' => json_encode(['es' => 'Asociación Específica', 'eu' => 'Elkarte espezifikoa']), 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 4. Estados de Reservas
        DB::table('estados_reservas')->insert([
            ['codigo' => 'activa', 'nombre' => json_encode(['es' => 'Activa', 'eu' => 'Aktiboa']), 'color_hex' => '#22c55e', 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'cancelada_usuario', 'nombre' => json_encode(['es' => 'Cancelada por Usuario', 'eu' => 'Erabiltzaileak bertan behera utzia']), 'color_hex' => '#f97316', 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'cancelada_admin', 'nombre' => json_encode(['es' => 'Cancelada por Ayuntamiento', 'eu' => 'Udalak bertan behera utzia']), 'color_hex' => '#ef4444', 'created_at' => $now, 'updated_at' => $now],
        ]);


        // 6. Niveles de Urgencia (Incidencias)
        DB::table('niveles_urgencia')->insert([
            ['codigo' => 'baja', 'nombre' => json_encode(['es' => 'Baja', 'eu' => 'Baxua']), 'sla_horas' => 168, 'color_hex' => '#3b82f6', 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'media', 'nombre' => json_encode(['es' => 'Media', 'eu' => 'Ertaina']), 'sla_horas' => 72, 'color_hex' => '#eab308', 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'alta', 'nombre' => json_encode(['es' => 'Alta', 'eu' => 'Altua']), 'sla_horas' => 24, 'color_hex' => '#f97316', 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'critica', 'nombre' => json_encode(['es' => 'Crítica', 'eu' => 'Kritikoa']), 'sla_horas' => 4, 'color_hex' => '#ef4444', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 7. Estados de Incidencias
        DB::table('estados_incidencias')->insert([
            ['nombre' => json_encode(['es' => 'Recibida', 'eu' => 'Jasoa']), 'color_hex' => '#64748b', 'is_initial' => true, 'is_final' => false, 'can_be_reopened' => false, 'orden_visualizacion' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => json_encode(['es' => 'En Proceso', 'eu' => 'Bidean']), 'color_hex' => '#3b82f6', 'is_initial' => false, 'is_final' => false, 'can_be_reopened' => false, 'orden_visualizacion' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => json_encode(['es' => 'Resuelta', 'eu' => 'Ebatzia']), 'color_hex' => '#22c55e', 'is_initial' => false, 'is_final' => true, 'can_be_reopened' => true, 'orden_visualizacion' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => json_encode(['es' => 'Desestimada', 'eu' => 'Ezetsia']), 'color_hex' => '#ef4444', 'is_initial' => false, 'is_final' => true, 'can_be_reopened' => false, 'orden_visualizacion' => 4, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 8. Fases de Procesos Participativos
        DB::table('proceso_fases')->insert([
            ['codigo' => 'borrador', 'nombre' => json_encode(['es' => 'Borrador (Interno)', 'eu' => 'Zirriborroa (Barnekoa)']), 'orden_visualizacion' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'publica', 'nombre' => json_encode(['es' => 'Fase Pública', 'eu' => 'Fase Publikoa']), 'orden_visualizacion' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'registrados', 'nombre' => json_encode(['es' => 'Fase Registrados', 'eu' => 'Erregistratuen Fasea']), 'orden_visualizacion' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'votacion', 'nombre' => json_encode(['es' => 'Fase de Votación', 'eu' => 'Bozketa Fasea']), 'orden_visualizacion' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'cerrada', 'nombre' => json_encode(['es' => 'Cerrada (Resultados)', 'eu' => 'Itxia (Emaitzak)']), 'orden_visualizacion' => 5, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 9. Tipos de Pregunta
        DB::table('tipos_pregunta')->insert([
            ['codigo' => 'radio', 'nombre' => json_encode(['es' => 'Selección Única', 'eu' => 'Aukera bakarra']), 'requires_options' => true, 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'checkbox', 'nombre' => json_encode(['es' => 'Selección Múltiple', 'eu' => 'Aukera anitza']), 'requires_options' => true, 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'texto', 'nombre' => json_encode(['es' => 'Texto Corto', 'eu' => 'Testu laburra']), 'requires_options' => false, 'created_at' => $now, 'updated_at' => $now],
            ['codigo' => 'textarea', 'nombre' => json_encode(['es' => 'Texto Largo', 'eu' => 'Testu luzea']), 'requires_options' => false, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 10. Zonas de prueba (Zonificación GIS)
        // Nota: Creamos un polígono cuadrado ficticio para pruebas
        DB::table('zonas')->insert([
            [
                'nombre' => json_encode(['es' => 'Barrio Centro', 'eu' => 'Erdialdea']),
                'poligono' => DB::raw("(ST_GeomFromText('POLYGON((-1.60 42.80, -1.58 42.80, -1.58 42.82, -1.60 42.82, -1.60 42.80))', 4326))"),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);

        // 11. Espacios de prueba
        DB::table('espacios')->insert([
            [
                'nombre' => json_encode(['es' => 'Polideportivo - Pista 1', 'eu' => 'Kiroldegia - 1. Pista']),
                'descripcion' => json_encode(['es' => 'Pista polivalente para fútbol sala y baloncesto', 'eu' => 'Areto-futbolerako eta saskibaloirako pista balioaniztuna']),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }
}
