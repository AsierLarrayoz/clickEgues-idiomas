<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('textos_legales', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();

            $table->json('titulo');
            $table->json('contenido');

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('textos_legales');
    }
};
