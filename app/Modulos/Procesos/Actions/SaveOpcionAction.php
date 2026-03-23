<?php

namespace App\Modulos\Procesos\Actions;

use App\Modulos\Procesos\Models\{ProcesoParticipacion, OpcionProceso};
use Illuminate\Support\Facades\DB;

class SaveOpcionAction
{
    public function execute(ProcesoParticipacion $proceso, array $data, ?OpcionProceso $opcion = null): OpcionProceso
    {
        return DB::transaction(function () use ($proceso, $data, $opcion) {
            $opcion = $opcion ?? new OpcionProceso(['proceso_id' => $proceso->id]);

            $opcion->fill([
                'titulo'              => $data['titulo'],
                'descripcion'         => $data['descripcion'],
                'estado'              => $data['estado'],
                'video_url'           => $data['video_url'] ?? null,
                'orden_visualizacion' => $opcion->exists ? $opcion->orden_visualizacion : ($proceso->opciones()->count() + 1),
            ]);

            $opcion->save();

            if (request()->hasFile('imagen')) {
                $opcion->addMediaFromRequest('imagen')->toMediaCollection('imagenes');
            }

            if (request()->hasFile('documento')) {
                $opcion->addMediaFromRequest('documento')->toMediaCollection('documentos');
            }

            return $opcion;
        });
    }
}
