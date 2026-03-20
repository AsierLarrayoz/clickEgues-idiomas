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
        Schema::create('asociacion_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asociacion_id')->constrained('asociaciones')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->foreignId('estado_id')->constrained('estados_asociacion_peticiones');
            $table->foreignId('aprobada_por')->nullable()->constrained('users');
            $table->timestamp('fecha_resuelta')->nullable();
            $table->boolean('is_manager')->default(false);
            $table->boolean('can_reserve')->default(false);

            $table->timestamps();
            $table->unique(['asociacion_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asociacion_user');
    }
};
