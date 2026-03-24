<?php

namespace App\Modulos\Reservas\Actions;

use App\Modulos\Reservas\Models\Espacio;
use App\Modulos\Reservas\Models\BloqueoEspacio;
use Carbon\Carbon;

class CalcularDisponibilidadAction
{
    public function execute(Espacio $espacio, string $startStr, string $endStr, ?int $editReservaId = null): array
    {
        $start = Carbon::parse($startStr)->setTimezone(config('app.timezone'));
        $end = Carbon::parse($endStr)->setTimezone(config('app.timezone'));

        $eventos = [];
        $ahora = now();
        $minTime = $ahora->copy()->addHours($espacio->antelacion_minima_horas);
        $maxDate = $ahora->copy()->addDays($espacio->dias_visibles_futuro)->endOfDay();
        $duracionSlot = $espacio->duracion_slot_minutos;

        // 1. Cargas
        $horarios = $espacio->horarios()->get();
        $bloqueos = $this->getBloqueos($espacio, $start, $end);
        $reservasHechas = $this->getReservasActivas($espacio, $start, $end);

        $toMin = fn(string $hhmm): int => (int)explode(':', $hhmm)[0] * 60 + (int)explode(':', $hhmm)[1];
        $fromMin = fn(int $m): string => str_pad((int)($m / 60), 2, '0', STR_PAD_LEFT) . ':' . str_pad($m % 60, 2, '0', STR_PAD_LEFT);

        // 2. Procesamiento de días
        for ($cursor = $start->copy()->startOfDay(); $cursor->lte($end); $cursor->addDay()) {
            if ($cursor->gt($maxDate)) break;

            $fecha = $cursor->toDateString();
            $horariosDelDia = $horarios->where('dia_semana', $cursor->dayOfWeekIso);

            foreach ($horariosDelDia as $h) {
                // LLAMADA A LA LÓGICA DE CORTE
                $trozosLibres = $this->calcularTrozosLibres($h, $bloqueos, $fecha, $toMin);

                foreach ($trozosLibres as $trozo) {
                    $minutoActual = $trozo['start'];

                    while (($minutoActual + $duracionSlot) <= $trozo['end']) {
                        $slotStart = Carbon::parse($fecha . ' ' . $fromMin($minutoActual));
                        $slotEnd = Carbon::parse($fecha . ' ' . $fromMin($minutoActual + $duracionSlot));

                        if ($slotStart->lt($minTime)) {
                            $minutoActual += $duracionSlot;
                            continue;
                        }

                        $eventos[] = $this->generarEventoSlot($slotStart, $slotEnd, $reservasHechas, $editReservaId);
                        $minutoActual += $duracionSlot;
                    }
                }
            }
        }

        // 3. Añadir bloqueos visuales rojos
        foreach ($bloqueos as $b) {
            $motivoTexto = is_array($b->motivo) ? ($b->motivo['es'] ?? '') : $b->motivo;
            $eventos[] = [
                'title' => '🔒 ' . $motivoTexto,
                'start' => $b->start_at->format('Y-m-d\TH:i:s'),
                'end' => $b->end_at->format('Y-m-d\TH:i:s'),
                'color' => '#f1416c',
                'className' => 'pe-none',
            ];
        }

        return $eventos;
    }

    private function getBloqueos($espacio, $start, $end)
    {
        return BloqueoEspacio::where(function ($q) use ($espacio) {
            $q->where('espacio_id', $espacio->id)->orWhereNull('espacio_id');
        })->where(function ($q) use ($start, $end) {
            $q->whereBetween('start_at', [$start, $end])
                ->orWhereBetween('end_at', [$start, $end])
                ->orWhere(fn($q2) => $q2->where('start_at', '<=', $start)->where('end_at', '>=', $end));
        })->get();
    }

    private function getReservasActivas($espacio, $start, $end)
    {
        return $espacio->reservas()->where('estado', 'activa')
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_at', [$start, $end])->orWhereBetween('end_at', [$start, $end]);
            })->get();
    }

    private function calcularTrozosLibres($horario, $bloqueos, $fecha, $toMin)
    {
        $trozosLibres = [['start' => $toMin(Carbon::parse($horario->start_time)->format('H:i')), 'end' => $toMin(Carbon::parse($horario->end_time)->format('H:i'))]];

        $franjasBloqueo = [];
        foreach ($bloqueos as $b) {
            $bStart = $b->start_at->toDateString();
            $bEnd = $b->end_at->toDateString();
            if ($fecha >= $bStart && $fecha <= $bEnd) {
                $franjasBloqueo[] = [
                    'start' => $fecha === $bStart ? $toMin($b->start_at->format('H:i')) : 0,
                    'end'   => $fecha === $bEnd   ? $toMin($b->end_at->format('H:i'))   : 1439,
                ];
            }
        }

        foreach ($franjasBloqueo as $b) {
            $nuevos = [];
            foreach ($trozosLibres as $t) {
                if ($b['start'] < $t['end'] && $b['end'] > $t['start']) {
                    if ($t['start'] < $b['start']) $nuevos[] = ['start' => $t['start'], 'end' => $b['start']];
                    if ($t['end'] > $b['end']) $nuevos[] = ['start' => $b['end'], 'end' => $t['end']];
                } else {
                    $nuevos[] = $t;
                }
            }
            $trozosLibres = $nuevos;
        }

        return $trozosLibres;
    }

    private function generarEventoSlot($start, $end, $reservas, $editReservaId)
    {
        $reservaQueOcupa = $reservas->first(fn($r) => $r->start_at < $end && $r->end_at > $start);

        $esMioEnEdicion = $reservaQueOcupa && $editReservaId && $reservaQueOcupa->id == $editReservaId;
        $ocupado = $reservaQueOcupa && !$esMioEnEdicion;

        if (!$ocupado) {
            return [
                'id' => 'slot_' . $start->timestamp,
                'title' => '',
                'start' => $start->format('Y-m-d\TH:i:s'),
                'end' => $end->format('Y-m-d\TH:i:s'),
                'color' => '#e8fff3',
                'textColor' => '#50cd89',
                'borderColor' => '#50cd89',
                'className' => 'slot-disponible',
                'extendedProps' => [
                    'is_available' => true,
                    'is_my_edition' => $esMioEnEdicion,
                    'timestamp_start' => $start->timestamp,
                    'timestamp_end' => $end->timestamp,
                ]
            ];
        }

        return [
            'id' => 'ocupado_' . $start->timestamp,
            'title' => __('Ocupado'),
            'start' => $start->format('Y-m-d\TH:i:s'),
            'end' => $end->format('Y-m-d\TH:i:s'),
            'color' => '#e4e6ef',
            'textColor' => '#7e8299',
            'borderColor' => '#e4e6ef',
            'className' => 'pe-none opacity-75',
            'extendedProps' => ['is_available' => false]
        ];
    }
}
