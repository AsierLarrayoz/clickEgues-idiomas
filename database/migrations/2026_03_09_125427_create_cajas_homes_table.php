<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('cajas_home', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // Identificador interno (ej: 'incidencias', 'reservas')
            $table->json('titulo');           // Bilingüe
            $table->json('descripcion');      // Bilingüe
            $table->string('icono');          // Clase de Metronic
            $table->string('ruta_url');       // Nombre de la ruta Laravel
            $table->integer('orden')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cajas_homes');
    }
};
