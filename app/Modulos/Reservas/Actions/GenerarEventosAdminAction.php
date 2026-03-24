<?php

namespace App\Modulos\Reservas\Actions;

use App\Modulos\Reservas\Models\Espacio;
use App\Modulos\Reservas\Models\BloqueoEspacio;
use Carbon\Carbon;

class GenerarEventosAdminAction
{
    public function execute(Espacio $espacio, string $startStr, string $endStr): array
    {
        $start = Carbon::parse($startStr);
        $end = Carbon::parse($endStr);
        $eventos = [];

        $horarios = $espacio->horarios()->get();
        $todosBloqueos = BloqueoEspacio::where(function ($q) use ($espacio) {
            $q->where('espacio_id', $espacio->id)->orWhereNull('espacio_id');
        })->where(function ($q) use ($start, $end) {
            $q->whereBetween('start_at', [$start, $end])
                ->orWhereBetween('end_at', [$start, $end])
                ->orWhere(function ($q2) use ($start, $end) {
                    $q2->where('start_at', '<=', $start)->where('end_at', '>=', $end);
                });
        })->get();

        $toMin   = fn(string $hhmm): int => (int)explode(':', $hhmm)[0] * 60 + (int)explode(':', $hhmm)[1];
        $fromMin = fn(int $m): string => str_pad((int)($m / 60), 2, '0', STR_PAD_LEFT) . ':' . str_pad($m % 60, 2, '0', STR_PAD_LEFT);

        // 1. Generar aperturas recortadas por los bloqueos
        foreach ($horarios as $h) {
            $diaCarbonDow = $h->dia_semana == 7 ? 0 : $h->dia_semana;
            $horarioStart = Carbon::parse($h->start_time)->format('H:i');
            $horarioEnd   = Carbon::parse($h->end_time)->format('H:i');

            $cursor = $start->copy()->startOfDay();

            while ($cursor->lte($end)) {
                if ($cursor->dayOfWeek !== $diaCarbonDow) {
                    $cursor->addDay();
                    continue;
                }

                $fecha   = $cursor->toDateString();
                $franjas = [];

                foreach ($todosBloqueos as $b) {
                    $bStartDate = $b->start_at->toDateString();
                    $bEndDate   = $b->end_at->toDateString();

                    if ($fecha >= $bStartDate && $fecha <= $bEndDate) {
                        $franjas[] = [
                            'start' => $fecha === $bStartDate ? $toMin($b->start_at->format('H:i')) : 0,
                            'end'   => $fecha === $bEndDate   ? $toMin($b->end_at->format('H:i'))   : 1439,
                        ];
                    }
                }

                $trozosLibres = [['start' => $toMin($horarioStart), 'end' => $toMin($horarioEnd)]];

                foreach ($franjas as $b) {
                    $nuevosTrozos = [];
                    foreach ($trozosLibres as $trozo) {
                        $s = $trozo['start'];
                        $e = $trozo['end'];

                        if ($b['start'] < $e && $b['end'] > $s) {
                            if ($s < $b['start']) $nuevosTrozos[] = ['start' => $s, 'end' => $b['start']];
                            if ($e > $b['end'])   $nuevosTrozos[] = ['start' => $b['end'], 'end' => $e];
                        } else {
                            $nuevosTrozos[] = $trozo;
                        }
                    }
                    $trozosLibres = $nuevosTrozos;
                }

                foreach ($trozosLibres as $index => $trozoFinal) {
                    $eventos[] = [
                        'id'          => 'horario_' . $h->id . '_' . $fecha . '_' . $index,
                        'groupId'     => 'disponibilidad',
                        'start'       => $fecha . 'T' . $fromMin($trozoFinal['start']) . ':00',
                        'end'         => $fecha . 'T' . $fromMin($trozoFinal['end']) . ':00',
                        'title'       => __('Horario Apertura'),
                        'color'       => '#f1faff',
                        'textColor'   => '#009ef7',
                        'borderColor' => '#009ef7',
                        'className'   => 'border border-dashed',
                        'extendedProps' => [
                            'type'       => 'horario',
                            'horario_id' => $h->id,
                        ]
                    ];
                }
                $cursor->addDay();
            }
        }

        // 2. Añadir Reservas Reales
        $reservas = $espacio->reservas()->whereBetween('start_at', [$start, $end])->where('estado', 'activa')->with('asociacion')->get();
        foreach ($reservas as $r) {
            $eventos[] = [
                'id' => "reserva_{$r->id}",
                'title' => '👥 ' . $r->asociacion->nombre,
                'start' => $r->start_at->format('Y-m-d\TH:i:s'),
                'end' => $r->end_at->format('Y-m-d\TH:i:s'),
                'color' => '#50cd89',
            ];
        }

        // 3. Añadir Bloqueos
        foreach ($todosBloqueos as $b) {
            $motivoTexto = is_array($b->motivo) ? ($b->motivo['es'] ?? '') : $b->motivo;
            $eventos[] = [
                'id' => "bloqueo_{$b->id}",
                'title' => '🔒 ' . $motivoTexto,
                'start' => $b->start_at->format('Y-m-d\TH:i:s'),
                'end' => $b->end_at->format('Y-m-d\TH:i:s'),
                'color' => '#f1416c',
                'className' => 'pe-none',
            ];
        }

        return $eventos;
    }
}
