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
        Schema::create('votos_proceso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proceso_id')->constrained('procesos_participacion')->cascadeOnDelete();
            $table->json('respuestas');
            $table->timestamp('fecha_voto')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votos_proceso');
    }
};
