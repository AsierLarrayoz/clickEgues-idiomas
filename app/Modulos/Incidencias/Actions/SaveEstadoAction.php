<?php

namespace App\Modulos\Incidencias\Actions;

use App\Modulos\Incidencias\Models\EstadoIncidencia;
use Illuminate\Support\Facades\DB;

class SaveEstadoAction
{
    /**
     * Guarda o actualiza un estado de incidencia con lógica de exclusividad.
     */
    public function execute(array $data, ?int $id = null): EstadoIncidencia
    {
        return DB::transaction(function () use ($data, $id) {
            $estado = $id ? EstadoIncidencia::findOrFail($id) : new EstadoIncidencia();

            // Asignación masiva (Recuerda tener estos campos en $fillable)
            $estado->fill([
                'nombre'              => $data['nombre'], // Array ['es' => ..., 'eu' => ...]
                'color_hex'           => $data['color_hex'],
                'orden_visualizacion' => $data['orden_visualizacion'],
                'is_initial'          => (bool)($data['is_initial'] ?? false),
                'is_final'            => (bool)($data['is_final'] ?? false),
                'can_be_reopened'     => (bool)($data['can_be_reopened'] ?? false),
            ]);

            $estado->save();

            // Regla de Negocio: Solo puede haber UN estado inicial en todo el Ayuntamiento
            if ($estado->is_initial) {
                EstadoIncidencia::where('id', '!=', $estado->id)
                    ->where('is_initial', true)
                    ->update(['is_initial' => false]);
            }

            return $estado;
        });
    }
}
