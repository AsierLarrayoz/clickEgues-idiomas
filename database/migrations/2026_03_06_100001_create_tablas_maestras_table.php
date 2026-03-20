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
        // 2.1 Módulo Usuarios
        //Registra cómo un ciudadano demostró que es quien dice ser (KYC).
        //Ejemplos de datos (filas): online_ocr (Validación automática por la App), manual_admin (El ciudadano fue físicamente al Ayuntamiento con su DNI)...
        Schema::create('metodos_verificacion', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->json('nombre');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        //Controla el flujo de aprobación cuando un ciudadano pide unirse a una asociación.
        //Ejemplos de datos: pendiente, aprobada, rechazada.
        //El código mirará esta tabla. Si la relación entre el usuario y la asociación no está en estado aprobada, el sistema le ocultará el botón de "Reservar en nombre de la asociación"
        Schema::create('estados_asociacion_peticiones', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->json('nombre');
            $table->timestamps();
        });

        // 2.2 Módulo Reservas
        //Define las reglas de quién tiene derecho a reservar un espacio físico concreto.
        Schema::create('tipos_acceso_espacios', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->json('nombre');
            $table->timestamps();
        });
        // Indica la situación legal de la reserva en el tiempo.
        // Ejemplos de datos: activa, cancelada_usuario, cancelada_admin.
        Schema::create('estados_reservas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->json('nombre');
            $table->string('color_hex', 7)->default('#000000');
            $table->timestamps();
        });

        // 2.3 Módulo Incidencias
        //Define la criticidad de una categoría de incidencia y el tiempo máximo de resolución si aplica.
        //Ejemplos de datos: baja (SLA: 168 horas / 1 semana), media (SLA: 72 horas), alta (SLA: 24 horas)
        Schema::create('niveles_urgencia', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->json('nombre');
            $table->integer('sla_horas')->nullable();
            $table->string('color_hex', 7)->default('#000000');
            $table->timestamps();
        });
        //Define los estados por los que puede pasar una incidencia a lo largo de su ciclo de vida.
        //Ejemplos de datos: nueva, en_proceso, resuelta, cerrada, reabierta.
        Schema::create('estados_incidencias', function (Blueprint $table) {
            $table->id();
            $table->json('nombre');
            $table->string('color_hex', 7)->default('#CCCCCC');
            $table->boolean('is_initial')->default(false);
            $table->boolean('is_final')->default(false);
            $table->boolean('can_be_reopened')->default(false);
            $table->integer('orden_visualizacion')->default(0);
            $table->timestamps();
        });

        // 2.4 Módulo Participaciónç
        //Controla el ciclo de vida de una votación o encuesta ciudadana.
        //Ejemplos de datos: borrador (Solo lo ven los admins), publica (Fase informativa para todos), registrados (Fase de debate), votacion (Se abre la urna), cerrada (Se muestran los resultados).
        Schema::create('proceso_fases', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->json('nombre');
            $table->integer('orden_visualizacion')->default(0);
            $table->timestamps();
        });
        // Le dice al Frontend qué componente HTML debe pintar en la pantalla para el constructor dinámico de encuestas.
        //Ejemplos de datos: radio (Selección única), checkbox (Selección múltiple), texto (Campo abierto).
        Schema::create('tipos_pregunta', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->json('nombre');
            $table->boolean('requires_options')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_pregunta');
        Schema::dropIfExists('proceso_fases');
        Schema::dropIfExists('estados_incidencias');
        Schema::dropIfExists('niveles_urgencia');
        Schema::dropIfExists('estados_reservas');
        Schema::dropIfExists('tipos_acceso_espacios');
        Schema::dropIfExists('estados_asociacion_peticiones');
        Schema::dropIfExists('metodos_verificacion');
    }
};
