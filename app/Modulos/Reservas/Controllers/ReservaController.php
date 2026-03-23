<?php

namespace App\Modulos\Reservas\Controllers;


use App\Http\Controllers\Controller;
use App\Modulos\Reservas\Models\Espacio;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Modulos\Reservas\Models\BloqueoEspacio;
use App\Modulos\Reservas\Models\Reserva;

class ReservaController extends Controller
{
    public function index(): View
    {
        $espacios = Espacio::where('is_active', true)->get();
        $asociacionesUsuario = auth()->user()->asociaciones();

        return view('reservas.index', compact('espacios', 'asociacionesUsuario'));
    }

    public function calendario(Espacio $espacio): View
    {
        abort_unless($espacio->is_active, 404, 'Este espacio no está disponible.');
        abort_unless(auth()->user()->asociaciones()->exists(), 403, 'No eres responsable de ninguna asociación.');

        $minTime = $espacio->horarios()->min('start_time') ?? '08:00:00';
        $maxTime = $espacio->horarios()->max('end_time') ?? '22:00:00';

        $asociacionId = request('asociacion_id');

        return view('reservas.calendario', compact('espacio', 'minTime', 'maxTime', 'asociacionId'));
    }

    public function disponibilidad(Request $request, Espacio $espacio): JsonResponse
    {
        $start = Carbon::parse($request->start)->setTimezone(config('app.timezone'));
        $end = Carbon::parse($request->end)->setTimezone(config('app.timezone'));

        $eventos = [];

        $ahora = now();
        $minTime = $ahora->copy()->addHours($espacio->antelacion_minima_horas);
        $maxDate = $ahora->copy()->addDays($espacio->dias_visibles_futuro)->endOfDay();
        $duracionSlot = $espacio->duracion_slot_minutos;

        // 1. Cargamos Horarios, Bloqueos y Reservas
        $horarios = $espacio->horarios()->get();
        $bloqueos = BloqueoEspacio::where(function ($q) use ($espacio) {
            $q->where('espacio_id', $espacio->id)->orWhereNull('espacio_id');
        })->where(function ($q) use ($start, $end) {
            $q->whereBetween('start_at', [$start, $end])
                ->orWhereBetween('end_at', [$start, $end])
                ->orWhere(function ($q2) use ($start, $end) {
                    $q2->where('start_at', '<=', $start)->where('end_at', '>=', $end);
                });
        })->get();

        $reservasHechas = $espacio->reservas()->where('estado', 'activa')
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_at', [$start, $end])->orWhereBetween('end_at', [$start, $end]);
            })->get();

        $toMin = fn(string $hhmm): int => (int)explode(':', $hhmm)[0] * 60 + (int)explode(':', $hhmm)[1];
        $fromMin = fn(int $m): string => str_pad((int)($m / 60), 2, '0', STR_PAD_LEFT) . ':' . str_pad($m % 60, 2, '0', STR_PAD_LEFT);

        for ($cursor = $start->copy()->startOfDay(); $cursor->lte($end); $cursor->addDay()) {
            if ($cursor->gt($maxDate)) break;

            $diaSemana = $cursor->dayOfWeekIso;
            $fecha = $cursor->toDateString();
            $horariosDelDia = $horarios->where('dia_semana', $diaSemana);

            foreach ($horariosDelDia as $h) {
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

                $trozosLibres = [['start' => $toMin(Carbon::parse($h->start_time)->format('H:i')), 'end' => $toMin(Carbon::parse($h->end_time)->format('H:i'))]];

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

                foreach ($trozosLibres as $trozo) {
                    $minutoActual = $trozo['start'];

                    while (($minutoActual + $duracionSlot) <= $trozo['end']) {
                        $slotStartCarbon = Carbon::parse($fecha . ' ' . $fromMin($minutoActual));
                        $slotEndCarbon = Carbon::parse($fecha . ' ' . $fromMin($minutoActual + $duracionSlot));

                        if ($slotStartCarbon->lt($minTime)) {
                            $minutoActual += $duracionSlot;
                            continue;
                        }

                        $ocupado = $reservasHechas->contains(function ($reserva) use ($slotStartCarbon, $slotEndCarbon) {
                            return $reserva->start_at < $slotEndCarbon && $reserva->end_at > $slotStartCarbon;
                        });

                        if (!$ocupado) {
                            // CAJAS VERDES (CLICABLES)
                            $eventos[] = [
                                'id' => 'slot_' . $slotStartCarbon->timestamp,
                                'title' => __('Libre'),
                                'start' => $slotStartCarbon->format('Y-m-d\TH:i:s'),
                                'end' => $slotEndCarbon->format('Y-m-d\TH:i:s'),
                                'color' => '#e8fff3', // Verde clarito
                                'textColor' => '#50cd89',
                                'borderColor' => '#50cd89',
                                'className' => 'slot-disponible',
                                'extendedProps' => [
                                    'is_available' => true,
                                    'timestamp_start' => $slotStartCarbon->timestamp,
                                    'timestamp_end' => $slotEndCarbon->timestamp,
                                ]
                            ];
                        } else {
                            // CAJAS GRISES (OCUPADAS)
                            $eventos[] = [
                                'id' => 'ocupado_' . $slotStartCarbon->timestamp,
                                'title' => __('Ocupado'),
                                'start' => $slotStartCarbon->format('Y-m-d\TH:i:s'),
                                'end' => $slotEndCarbon->format('Y-m-d\TH:i:s'),
                                'color' => '#e4e6ef',
                                'textColor' => '#7e8299',
                                'borderColor' => '#e4e6ef',
                                'className' => 'pe-none opacity-75',
                                'extendedProps' => ['is_available' => false]
                            ];
                        }

                        $minutoActual += $duracionSlot;
                    }
                }
            }
        }

        // 3. Añadimos los bloqueos rojos encima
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

        return response()->json($eventos);
    }

    public function store(Request $request, Espacio $espacio): RedirectResponse
    {
        // 1. Validamos los datos que vienen del modal
        $validated = $request->validate([
            'asociacion_id' => 'required|integer',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'observaciones' => 'nullable|string|max:500',
        ]);

        abort_unless($espacio->is_active, 404, 'Este espacio no está disponible.');

        $esSuAsociacion = auth()->user()->asociaciones()->where('asociaciones.id', $validated['asociacion_id'])->exists();
        abort_unless($esSuAsociacion, 403, 'No tienes permiso para reservar en nombre de esta asociación.');

        Reserva::create([
            'espacio_id' => $espacio->id,
            'asociacion_id' => $validated['asociacion_id'],
            'user_id' => auth()->id(),
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'estado' => 'activa',
            'observaciones' => $validated['observaciones'],
        ]);

        return redirect()->route('reservas.espacios.index')
            ->with('success', __('¡Reserva confirmada con éxito!'));
    }
    public function misReservas()
    {
        $user = auth()->user();
        $asociacionesIds = $user->asociaciones()->pluck('asociaciones.id');

        $reservas = Reserva::with(['espacio', 'asociacion'])
            ->whereIn('asociacion_id', $asociacionesIds)
            ->orderBy('start_at', 'desc')
            ->paginate(10);

        return view('reservas.mis_reservas', compact('reservas'));
    }

    public function update(Request $request, Reserva $reserva): RedirectResponse
    {
        $esSuAsociacion = auth()->user()->asociaciones()->whereKey($reserva->asociacion_id)->exists();
        abort_unless($esSuAsociacion, 403, 'No puedes editar esta reserva.');
        $validated = $request->validate([
            'start_at' => 'accepted|date|before:end_at',
            'end_at' => 'accepted|date|after:start_at',
            'observaciones' => 'nullable|string|max:500',
        ]);
        $reserva->update(['observaciones' => $validated['observaciones']]);
        return back()->with('success', __('Observaciones actualizadas correctamente.'));
    }

    public function destroy(Reserva $reserva): RedirectResponse
    {
        $esSuAsociacion = auth()->user()->asociaciones()->whereKey($reserva->asociacion_id)->exists();
        abort_unless($esSuAsociacion, 403, 'No puedes cancelar esta reserva.');

        if (Carbon::parse($reserva->start_at)->isPast()) {
            return back()->with('error', __('No puedes cancelar una reserva que ya ha comenzado o finalizado.'));
        }

        $reserva->delete();

        return back()->with('success', __('Reserva cancelada con éxito.'));
    }
}
