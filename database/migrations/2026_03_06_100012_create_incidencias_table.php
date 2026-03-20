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
        Schema::create('incidencias', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('categoria_id')->constrained('incidencia_categorias');
            $table->foreignId('zona_id')->nullable()->constrained();
            $table->foreignId('estado_id')->constrained('estados_incidencias');

            $table->json('titulo');
            $table->json('descripcion');

            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->geometry('coordenadas');
            $table->string('detalles_direccion')->nullable();

            $table->timestamps();
            $table->softDeletes();
            $table->spatialIndex('coordenadas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidencias');
    }
};
