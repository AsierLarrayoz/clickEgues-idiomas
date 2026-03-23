<?php

namespace App\Actions\Participacion;

use App\Modulos\Procesos\Models\ProcesoParticipacion;
use App\Modulos\Procesos\Models\OpcionProceso;
use Illuminate\Support\Facades\DB;

class RegistrarVotoAction
{
    public function execute(ProcesoParticipacion $proceso, OpcionProceso $opcion, int $userId): void
    {
        DB::transaction(function () use ($proceso, $opcion, $userId) {
            // A) Registro de identidad (Para evitar doble voto)
            DB::table('participantes_proceso')->insert([
                'user_id' => $userId,
                'proceso_id' => $proceso->id,
                'fecha_participacion' => now(),
            ]);

            // B) Registro de voto anónimo
            DB::table('votos_proceso')->insert([
                'proceso_id' => $proceso->id,
                'respuestas' => json_encode(['opcion_elegida_id' => $opcion->id]),
                'fecha_voto' => now(),
            ]);

            // C) Incremento del contador desnormalizado
            $opcion->increment('total_votos');
        });
    }
}
