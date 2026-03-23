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
        Schema::table('procesos_participacion', function (Blueprint $table) {
            $table->boolean('permite_propuestas_ciudadanas')->default(false)->after('fase_actual_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('procesos_participacion', function (Blueprint $table) {
            $table->dropColumn('permite_propuestas_ciudadanas');
        });
    }
};
