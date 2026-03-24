<?php

namespace Database\Seeders;

use App\Modulos\Usuarios\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
            UserAndPermissionsSeeder::class,
            CajasHomeSeeder::class,
            DepartamentosSeeder::class,
        ]);
    }
}
