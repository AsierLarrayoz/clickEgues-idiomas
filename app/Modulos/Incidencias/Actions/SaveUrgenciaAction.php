<?php

namespace App\Modulos\Incidencias\Actions;

use App\Modulos\Incidencias\Models\NivelUrgencia;
use Illuminate\Support\Str;

class SaveUrgenciaAction
{
    /**
     * Guarda o actualiza un nivel de urgencia con cálculo de SLA.
     */
    public function execute(array $data, ?int $id = null): NivelUrgencia
    {
        $urgencia = $id ? NivelUrgencia::findOrFail($id) : new NivelUrgencia();

        if (!$id) {
            $urgencia->codigo = Str::slug($data['nombre']['es'] ?? 'urgencia');
        }

        $urgencia->fill([
            'nombre'    => $data['nombre'], // Array ['es' => ..., 'eu' => ...]
            'sla_horas' => $data['sla_horas'],
            'color_hex' => $data['color_hex'],
        ]);

        $urgencia->save();

        return $urgencia;
    }
}
