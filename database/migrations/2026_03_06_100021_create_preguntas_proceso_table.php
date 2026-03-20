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
        Schema::create('preguntas_proceso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proceso_id')->constrained('procesos_participacion')->cascadeOnDelete();
            $table->json('texto_pregunta');
            $table->json('texto_ayuda')->nullable();

            $table->foreignId('tipo_pregunta_id')->constrained('tipos_pregunta');
            $table->json('options')->nullable();

            $table->boolean('requerida')->default(true);
            $table->integer('orden_visualizacion')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preguntas_proceso');
    }
};
