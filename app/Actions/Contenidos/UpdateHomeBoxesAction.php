<?php

namespace App\Actions\Contenidos;

use App\Models\CajasHome;

class UpdateHomeBoxesAction
{
    public function execute(array $data)
    {
        // $data vendría del formulario con un array de IDs y sus órdenes/estados
        foreach ($data['items'] as $item) {
            CajasHome::where('id', $item['id'])->update([
                'orden' => $item['orden'],
                'is_active' => isset($item['is_active'])
            ]);
        }
    }
}
