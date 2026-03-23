<?php

namespace App\Modulos\Asociaciones\Actions;

use App\Modulos\Asociaciones\Models\Asociacion;
use Illuminate\Support\Facades\DB;

class CreateAsociacionAction
{
    public function execute(array $data): Asociacion
    {
        return DB::transaction(function () use ($data) {
            $asociacion = Asociacion::create([
                'nombre'      => $data['nombre'],
                'cif'         => $data['cif'],
                'descripcion' => $data['descripcion'],
                'email'       => $data['email'],
                'telefono'    => $data['telefono'],
                'is_active'   => $data['is_active'] ?? false,
            ]);

            $asociacion->usuarios()->attach($data['manager_id'], [
                'estado_id'      => 2, // Activo
                'is_manager'     => true,
                'can_reserve'    => true,
                'aprobada_por'   => auth()->id(),
                'fecha_resuelta' => now(),
            ]);

            return $asociacion;
        });
    }
}
