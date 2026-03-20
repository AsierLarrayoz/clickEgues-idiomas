<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('espacios', function (Blueprint $table) {
            $table->id();
            $table->json('nombre'); // JSON para Spatie Translatable
            $table->json('descripcion')->nullable();

            // --- REGLAS DE RESERVA DEL ADMIN ---
            $table->integer('duracion_slot_minutos')->default(30);
            $table->integer('max_slots_reserva')->default(4);
            $table->integer('antelacion_minima_horas')->default(24);
            $table->integer('dias_visibles_futuro')->default(30);

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('espacios');
    }
};
