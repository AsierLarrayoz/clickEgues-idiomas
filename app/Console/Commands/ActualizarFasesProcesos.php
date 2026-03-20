<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{ProcesoParticipacion, ProcesoFase};

class ActualizarFasesProcesos extends Command
{
    protected $signature = 'procesos:actualizar-fases';
    protected $description = 'Actualiza automáticamente la fase de los procesos basándose en sus fechas.';

    public function handle()
    {
        // 1. Cargamos todas las fases (ej: $fases['votacion'] nos da su ID)
        $fases = ProcesoFase::pluck('id', 'codigo')->toArray();

        // 2. Buscamos procesos que tengan automatización (fechas) y que NO estén ya cerrados
        $procesos = ProcesoParticipacion::whereNotNull('fecha_cierre')
            ->where('fase_actual_id', '!=', $fases['cerrada'] ?? 0)
            ->get();

        $actualizados = 0;
        $ahora = now();

        foreach ($procesos as $proceso) {
            $faseCorrectaId = $proceso->fase_actual_id;

            // Evaluamos desde la fecha MÁS TARDÍA a la más temprana
            if ($proceso->fecha_cierre && $ahora->greaterThanOrEqualTo($proceso->fecha_cierre)) {
                $faseCorrectaId = $fases['cerrada'];
            } elseif ($proceso->fecha_fase_votacion && $ahora->greaterThanOrEqualTo($proceso->fecha_fase_votacion)) {
                $faseCorrectaId = $fases['votacion'];
            } elseif ($proceso->fecha_fase_registrados && $ahora->greaterThanOrEqualTo($proceso->fecha_fase_registrados)) {
                $faseCorrectaId = $fases['registrados'];
            } elseif ($proceso->fecha_fase_publica && $ahora->greaterThanOrEqualTo($proceso->fecha_fase_publica)) {
                $faseCorrectaId = $fases['publica'];
            }

            // Si la fase ha cambiado, la actualizamos en la base de datos
            if ($faseCorrectaId !== $proceso->fase_actual_id) {
                $proceso->update(['fase_actual_id' => $faseCorrectaId]);
                $this->info("Proceso ID {$proceso->id} movido a la fase ID: {$faseCorrectaId}");
                $actualizados++;
            }
        }

        $this->info("Revisión completada. Se han actualizado {$actualizados} procesos.");
    }
}
