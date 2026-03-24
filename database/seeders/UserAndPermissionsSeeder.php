<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modulos\Usuarios\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Limpiar la caché de Spatie antes de empezar
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. CREAR PERMISOS (Directamente uno por uno para asegurar persistencia)
        $permissions = [
            'ver incidencias',
            'crear incidencias',
            'gestionar incidencias',
            'reservar espacios',
            'gestionar espacios',
            'votar',
            'gestionar usuarios',
            'ver estadisticas',
        ];

        foreach ($permissions as $permission) {
            // Usamos updateOrCreate para evitar fallos si ya existen
            Permission::updateOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['name' => $permission]
            );
        }

        // --- TRUCO DE ARQUITECTO: Forzamos a Laravel a leer de nuevo la BD ---
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 3. CREAR ROLES Y ASIGNAR PERMISOS

        // Super Admin
        $roleAdmin = Role::updateOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

        // Técnico Municipal
        $roleTecnico = Role::updateOrCreate(['name' => 'tecnico', 'guard_name' => 'web']);
        $roleTecnico->syncPermissions([
            'ver incidencias',
            'gestionar incidencias',
            'ver estadisticas'
        ]);

        // Ciudadano Base
        $roleCiudadano = Role::updateOrCreate(['name' => 'ciudadano', 'guard_name' => 'web']);
        $roleCiudadano->syncPermissions([
            'ver incidencias',
            'crear incidencias',
            'reservar espacios'
        ]);

        // 4. CREAR USUARIOS DE PRUEBA
        $this->seedUsers();
    }

    private function seedUsers()
    {
        // Administrador
        $admin = User::updateOrCreate(
            ['email' => 'admin@clickegues.es'],
            [
                'nombre' => 'Admin',
                'apellido_uno' => 'Click',
                'apellido_dos' => 'Egüés',
                'password' => Hash::make('admin123'),
                'is_verified' => true,
                'verified_at' => now(), // <-- CORREGIDO: Usamos el nombre de tu tabla
            ]
        );
        $admin->assignRole('super-admin');

        // Ciudadano Verificado (Ana)
        $ana = User::updateOrCreate(
            ['email' => 'ana@gmail.com'],
            [
                'nombre' => 'Ana',
                'apellido_uno' => 'García',
                'password' => Hash::make('ciudadano123'),
                'is_verified' => true,
                'verified_at' => now(), // <-- CORREGIDO
                'fecha_nacimiento' => '1990-05-15',
                'mobile_bridge_token' => Str::random(60),
            ]
        );
        $ana->assignRole('ciudadano');

        // Ciudadano No Verificado (Pedro)
        $pedro = User::updateOrCreate(
            ['email' => 'pedro@gmail.com'],
            [
                'nombre' => 'Pedro',
                'apellido_uno' => 'Novato',
                'password' => Hash::make('ciudadano123'),
                'is_verified' => false,
                'verified_at' => null, // <-- Este no está verificado
            ]
        );
        $pedro->assignRole('ciudadano');
    }
}
