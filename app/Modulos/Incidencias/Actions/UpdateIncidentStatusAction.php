<?php

namespace App\Modulos\Incidencias\Actions;

use App\Modulos\Incidencias\Models\{Incidencia, HiloIncidencia};
use Illuminate\Support\Facades\{DB, Auth, App};

class UpdateIncidentStatusAction
{
    /**
     * Actualiza el estado, categoría o urgencia y registra el rastro en el hilo.
     */
    public function execute(Incidencia $incidencia, array $data): Incidencia
    {
        return DB::transaction(function () use ($incidencia, $data) {
            $estadoAntiguoId = $incidencia->estado_id;

            // 1. Actualización masiva de campos permitidos
            // Usamos fill para que Eloquent detecte qué ha cambiado
            $incidencia->fill([
                'categoria_id'     => $data['categoria_id'] ?? $incidencia->categoria_id,
                'estado_id'        => $data['estado_id'] ?? $incidencia->estado_id,
                'urgency_level_id' => $data['urgencia_id'] ?? $incidencia->urgency_level_id,
            ]);

            $cambioEstado = $incidencia->isDirty('estado_id');

            // 2. Solo guardamos si hay cambios reales
            if ($incidencia->isDirty()) {
                $incidencia->save();
            }

            // 3. Registro en el Hilo (Timeline / Auditoría)
            if (!empty($data['comentario']) || $cambioEstado) {
                $incidencia->hilos()->create([
                    'user_id'           => Auth::id(),
                    'antiguo_estado_id' => $estadoAntiguoId,
                    'nuevo_estado_id'   => $incidencia->estado_id,
                    'es_interna'        => (bool)($data['es_interna'] ?? false),
                    'mensaje'           => !empty($data['comentario'])
                        ? [App::getLocale() => $data['comentario']]
                        : null,
                ]);
            }

            return $incidencia;
        });
    }
}
