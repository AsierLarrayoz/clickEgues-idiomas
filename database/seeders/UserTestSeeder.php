<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Crear un Super Administrador
        $admin = \App\Models\User::create([
            'nombre' => 'Admin',
            'apellido_uno' => 'Sistema',
            'email' => 'admin@clickegues.com',
            'password' => bcrypt('12345678'),
            'is_verified' => true,
        ]);
        $admin->assignRole('super-admin');

        // Crear un Ciudadano Normal (No verificado)
        $user = \App\Models\User::create([
            'nombre' => 'Juan',
            'apellido_uno' => 'Pueblo',
            'email' => 'juan@gmail.com',
            'password' => bcrypt('12345678'),
            'is_verified' => false,
        ]);
        $user->assignRole('ciudadano');
    }
}
