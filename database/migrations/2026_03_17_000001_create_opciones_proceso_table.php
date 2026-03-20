<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opciones_proceso', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proceso_id')
                ->constrained('procesos_participacion')
                ->cascadeOnDelete();

            // Null si es una opción oficial del Ayuntamiento
            $table->foreignId('autor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->json('titulo');
            $table->json('descripcion')->nullable();
            $table->string('video_url')->nullable();

            $table->enum('estado', [
                'borrador',
                'oficial',
                'propuesta_ciudadana',
                'finalista',
                'descartada',
            ])->default('propuesta_ciudadana');

            // Nota de moderación interna (solo admins la ven)
            $table->text('nota_moderacion')->nullable();

            $table->integer('orden_visualizacion')->default(0);
            $table->integer('total_votos')->default(0); // Desnormalizado para rendimiento

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opciones_proceso');
    }
};
