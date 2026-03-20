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
        Schema::create('procesos_participacion', function (Blueprint $table) {
            $table->id();
            $table->json('titulo');
            $table->json('descripcion')->nullable();
            $table->string('imagen_destacada')->nullable();
            $table->foreignId('fase_actual_id')->constrained('proceso_fases');

            $table->dateTime('fecha_fase_publica')->nullable();
            $table->dateTime('fecha_fase_registrados')->nullable();
            $table->dateTime('fecha_fase_votacion')->nullable();
            $table->dateTime('fecha_cierre')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procesos_participacion');
    }
};
