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
        Schema::table('incidencias', function (Blueprint $table) {
            // Añadimos la columna. 
            // He puesto 'niveles_urgencia' que es como se suele llamar la tabla según tu controlador
            $table->foreignId('urgency_level_id')
                ->nullable()
                ->after('categoria_id') // Para que quede ordenada en la DB
                ->constrained('niveles_urgencia')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->dropForeign(['urgency_level_id']);
            $table->dropColumn('urgency_level_id');
        });
    }
};
