<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();

            // Relaciones: Dónde, Para quién, Quién hizo el clic
            $table->foreignId('espacio_id')->constrained('espacios')->cascadeOnDelete();
            $table->foreignId('asociacion_id')->constrained('asociaciones')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Rango exacto de la reserva (Ej: 2026-03-25 18:00:00 a 19:30:00)
            $table->dateTime('start_at');
            $table->dateTime('end_at');

            // Control de estado
            $table->enum('estado', ['activa', 'cancelada'])->default('activa');
            $table->json('razon_cancelacion')->nullable(); // Por si la asociación o el admin quieren justificarlo

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
