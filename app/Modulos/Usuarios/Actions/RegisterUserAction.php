<?php

namespace App\Modulos\Usuarios\Actions;

use App\Modulos\Usuarios\Models\User;
use App\Modulos\Usuarios\Models\Padron;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegisterUserAction
{
    public function execute(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $isVerified = $this->checkCensus($data['dni'], $data['fecha_nacimiento']);

            $user = User::create([
                'nombre' => $data['nombre'],
                'apellido_uno' => $data['apellido_uno'],
                'apellido_dos' => $data['apellido_dos'] ?? null,
                'email' => $data['email'],
                'dni' => $data['dni'],
                'fecha_nacimiento' => $data['fecha_nacimiento'],
                'password' => Hash::make($data['password']),
                'mobile_bridge_token' => Str::random(60),
                'is_verified' => $isVerified,
                'verified_at' => $isVerified ? now() : null,
                'metodo_verificacion_id' => $isVerified ? 1 : null,
            ]);

            $user->assignRole('ciudadano');

            return $user;
        });
    }

    private function checkCensus($dni, $birthDate): bool
    {
        return Padron::where('dni', $dni)
            ->where('fecha_nacimiento', $birthDate)
            ->where('is_active', true)
            ->exists();
    }
}
