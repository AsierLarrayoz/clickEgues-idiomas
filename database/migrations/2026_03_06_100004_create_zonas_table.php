<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('zonas', function (Blueprint $table) {
            $table->id();
            $table->json('nombre');
            $table->geometry('poligono'); // Polígono espacial
            $table->string('color_hex', 7)->default('#3b82f6'); // <-- AÑADIR ESTA LÍNEA
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->spatialIndex('poligono');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zonas');
    }
};
