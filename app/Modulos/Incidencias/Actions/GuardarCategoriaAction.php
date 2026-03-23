<?php

namespace App\Modulos\Incidencias\Actions;

use App\Modulos\Incidencias\Models\IncidenciaCategoria;
use Illuminate\Support\Facades\DB;

class GuardarCategoriaAction
{
    /**
     * Guarda o actualiza una categoría multilingüe.
     */
    public function execute(array $data, ?int $id = null): IncidenciaCategoria
    {
        return DB::transaction(function () use ($data, $id) {
            // Buscamos la categoría existente o creamos una instancia nueva
            $category = $id ? IncidenciaCategoria::findOrFail($id) : new IncidenciaCategoria();

            // Usamos fill para asignar los campos masivos (Asegúrate de tenerlos en $fillable en el modelo)
            $category->fill([
                'nombre'           => $data['nombre'], // Spatie maneja el array ['es' => ..., 'eu' => ...]
                'departamento_id'  => $data['departamento_id'],
                'urgency_level_id' => $data['urgency_level_id'],
                'is_active'        => $data['is_active'] ?? true,
            ]);

            $category->save();

            return $category;
        });
    }
}
