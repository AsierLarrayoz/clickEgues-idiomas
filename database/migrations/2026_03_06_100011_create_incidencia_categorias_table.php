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
        Schema::create('incidencia_categorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->constrained()->cascadeOnDelete();
            $table->json('nombre');
            $table->foreignId('urgency_level_id')->constrained('niveles_urgencia');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidencia_categorias');
    }
};
