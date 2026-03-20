<?php

namespace App\Actions\Departamentos;

use App\Models\Departamento;
use Illuminate\Support\Facades\DB;

class CreateDepartamentoAction
{
    public function execute(array $data): Departamento
    {
        return DB::transaction(function () use ($data) {
            $departamento = Departamento::create([
                'nombre' => $data['nombre'],
                'email'  => $data['email'],
            ]);

            $departamento->trabajadores()->attach($data['manager_id'], [
                'is_manager' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $departamento;
        });
    }
}
