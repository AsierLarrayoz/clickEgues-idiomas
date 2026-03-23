<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('espacios', function (Blueprint $table) {
            // Añadimos el campo 'foto' que puede ser nulo (por si no tienen foto)
            $table->string('foto')->nullable()->after('nombre');
        });
    }

    public function down(): void
    {
        Schema::table('espacios', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};
