<?php

namespace App\Modulos\Zonas\Actions;

use App\Modulos\Zonas\Models\Zona;

use Illuminate\Support\Facades\DB;

class SaveZonaAction
{
    public function execute(array $data, ?int $id = null): Zona
    {
        $zona = $id ? Zona::findOrFail($id) : new Zona();

        $zona->nombre = $data['nombre'];
        $zona->color_hex = $data['color_hex'];
        $zona->is_active = $data['is_active'] ?? true;

        // Inyectamos el polígono en crudo ANTES de guardar
        if (!empty($data['poligono_wkt'])) {
            $zona->poligono = DB::raw("ST_GeomFromText('{$data['poligono_wkt']}', 4326)");
        }

        $zona->save();

        return $zona;
    }
}
