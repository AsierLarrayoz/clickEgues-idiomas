<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comentarios_proceso', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proceso_id')
                ->constrained('procesos_participacion')
                ->cascadeOnDelete();

            // Null = comentario sobre el proceso en general
            $table->foreignId('opcion_id')
                ->nullable()
                ->constrained('opciones_proceso')
                ->cascadeOnDelete();

            $table->foreignId('autor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Self-referencing para respuestas anidadas (1 nivel)
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('comentarios_proceso')
                ->cascadeOnDelete();

            $table->text('cuerpo');

            $table->enum('estado', [
                'visible',
                'oculto_moderacion',
                'eliminado_autor',
            ])->default('visible');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comentarios_proceso');
    }
};
