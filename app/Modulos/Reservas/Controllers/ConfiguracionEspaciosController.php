<?php

namespace App\Modulos\Reservas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Reservas\Models\Espacio;
use App\Modulos\Reservas\Models\HorarioEspacio;
use App\Modulos\Reservas\Models\BloqueoEspacio;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class ConfiguracionEspaciosController extends Controller
{
    // ==========================================
    // 1. CRUD DEL ESPACIO (Reglas del Ayuntamiento)
    // ==========================================

    public function index(): View
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        $espacios = Espacio::all();
        $idiomas = ['es' => 'Castellano', 'eu' => 'Euskera'];

        return view('admin.configuracion.espacios.index', compact('espacios', 'idiomas'));
    }




    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|array',
            'descripcion' => 'nullable|array',
            'duracion_slot_minutos' => 'required|integer|min:5',
            'max_slots_reserva' => 'required|integer|min:1',
            'antelacion_minima_horas' => 'required|integer|min:0',
            'dias_visibles_futuro' => 'required|integer|min:1',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Validación de imagen
        ]);

        $data = [
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'duracion_slot_minutos' => $validated['duracion_slot_minutos'],
            'max_slots_reserva' => $validated['max_slots_reserva'],
            'antelacion_minima_horas' => $validated['antelacion_minima_horas'],
            'dias_visibles_futuro' => $validated['dias_visibles_futuro'],
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('espacios', 'public');
        }

        Espacio::create($data);

        return back()->with('success', __('Espacio creado correctamente.'));
    }

    public function update(Request $request, Espacio $espacio): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|array',
            'descripcion' => 'nullable|array',
            'duracion_slot_minutos' => 'required|integer|min:5',
            'max_slots_reserva' => 'required|integer|min:1',
            'antelacion_minima_horas' => 'required|integer|min:0',
            'dias_visibles_futuro' => 'required|integer|min:1',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'duracion_slot_minutos' => $validated['duracion_slot_minutos'],
            'max_slots_reserva' => $validated['max_slots_reserva'],
            'antelacion_minima_horas' => $validated['antelacion_minima_horas'],
            'dias_visibles_futuro' => $validated['dias_visibles_futuro'],
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('foto')) {
            if ($espacio->foto) {
                Storage::disk('public')->delete($espacio->foto);
            }
            $data['foto'] = $request->file('foto')->store('espacios', 'public');
        }

        if ($request->input('avatar_remove') == '1' && ! $request->hasFile('foto')) {
            if ($espacio->foto) {
                Storage::disk('public')->delete($espacio->foto);
            }
            $data['foto'] = null;
        }

        $espacio->update($data);

        return back()->with('success', __('Espacio actualizado correctamente.'));
    }

    public function destroy(Espacio $espacio): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);
        $espacio->delete();
        return back()->with('success', __('Espacio eliminado correctamente.'));
    }


    // ==========================================
    // 2. CALENDARIO Y DATOS PARA FULLCALENDAR
    // ==========================================

    public function calendario(Espacio $espacio): View
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        $horarios = $espacio->horarios()->orderBy('dia_semana')->orderBy('start_time')->get();

        return view('admin.configuracion.espacios.calendario', compact('espacio', 'horarios'));
    }

    public function eventos(Request $request, Espacio $espacio): JsonResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        $start = Carbon::parse($request->start);
        $end = Carbon::parse($request->end);
        $eventos = [];

        // 1. Cargamos Horarios y Bloqueos (Específicos y Globales)
        $horarios = $espacio->horarios()->get();
        $todosBloqueos = BloqueoEspacio::where(function ($q) use ($espacio) {
            $q->where('espacio_id', $espacio->id)->orWhereNull('espacio_id');
        })
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_at', [$start, $end])
                    ->orWhereBetween('end_at', [$start, $end])
                    ->orWhere(function ($q2) use ($start, $end) {
                        // Bloqueo que engloba TODO el rango visible
                        $q2->where('start_at', '<=', $start)
                            ->where('end_at', '>=', $end);
                    });
            })->get();

        // Helpers mágicos para convertir de HH:MM a minutos y viceversa
        $toMin   = fn(string $hhmm): int => (int)explode(':', $hhmm)[0] * 60 + (int)explode(':', $hhmm)[1];
        $fromMin = fn(int $m): string => str_pad((int)($m / 60), 2, '0', STR_PAD_LEFT) . ':' . str_pad($m % 60, 2, '0', STR_PAD_LEFT);

        // 2. Generar aperturas día por día (con recortes matemáticos)
        foreach ($horarios as $h) {
            $diaCarbonDow = $h->dia_semana == 7 ? 0 : $h->dia_semana;
            $horarioStart = Carbon::parse($h->start_time)->format('H:i');
            $horarioEnd   = Carbon::parse($h->end_time)->format('H:i');

            $cursor = $start->copy()->startOfDay();

            while ($cursor->lte($end)) {
                // Solo procesamos si el día de la semana coincide con la regla de apertura
                if ($cursor->dayOfWeek !== $diaCarbonDow) {
                    $cursor->addDay();
                    continue;
                }

                $fecha   = $cursor->toDateString();
                $franjas = []; // Franjas bloqueadas para este día específico en minutos

                // Calcular qué parte del día está bloqueada por cada registro rojo
                foreach ($todosBloqueos as $b) {
                    $bStartDate = $b->start_at->toDateString();
                    $bEndDate   = $b->end_at->toDateString();

                    if ($fecha >= $bStartDate && $fecha <= $bEndDate) {
                        $franjas[] = [
                            // Si el bloqueo empezó días atrás, hoy está bloqueado desde el minuto 0
                            'start' => $fecha === $bStartDate ? $toMin($b->start_at->format('H:i')) : 0,
                            // Si el bloqueo termina en días futuros, hoy está bloqueado hasta el minuto 1439 (23:59)
                            'end'   => $fecha === $bEndDate   ? $toMin($b->end_at->format('H:i'))   : 1439,
                        ];
                    }
                }

                // Generar trozos libres. Empezamos con el horario completo del día
                $trozosLibres = [
                    ['start' => $toMin($horarioStart), 'end' => $toMin($horarioEnd)]
                ];

                // Recortar la franja azul con cada franja de bloqueo rojo
                foreach ($franjas as $b) {
                    $nuevosTrozos = [];
                    foreach ($trozosLibres as $trozo) {
                        $s = $trozo['start'];
                        $e = $trozo['end'];

                        // Si hay solapamiento estricto
                        if ($b['start'] < $e && $b['end'] > $s) {
                            // ¿Queda hueco por delante?
                            if ($s < $b['start']) {
                                $nuevosTrozos[] = ['start' => $s, 'end' => $b['start']];
                            }
                            // ¿Queda hueco por detrás?
                            if ($e > $b['end']) {
                                $nuevosTrozos[] = ['start' => $b['end'], 'end' => $e];
                            }
                            // Si el bloqueo engulle todo el trozo, no añadimos nada (lo borramos)
                        } else {
                            // No se tocan, sobrevive intacto
                            $nuevosTrozos[] = $trozo;
                        }
                    }
                    $trozosLibres = $nuevosTrozos;
                }

                // Convertir los trozos libres sobrevivientes en eventos azules para el calendario
                foreach ($trozosLibres as $index => $trozoFinal) {
                    $eventos[] = [
                        'id'        => 'horario_' . $h->id . '_' . $fecha . '_' . $index, // ID único real
                        'groupId'   => 'disponibilidad',
                        'start'     => $fecha . 'T' . $fromMin($trozoFinal['start']) . ':00',
                        'end'       => $fecha . 'T' . $fromMin($trozoFinal['end']) . ':00',
                        'title'     => __('Horario Apertura'),
                        'color'     => '#f1faff',
                        'textColor' => '#009ef7',
                        'borderColor' => '#009ef7', // Para mantener tu estilo original
                        'className' => 'border border-dashed',
                        'extendedProps' => [
                            'type'       => 'horario',
                            'horario_id' => $h->id,
                            'dia_semana' => $h->dia_semana,
                            'start_time' => $horarioStart,
                            'end_time'   => $horarioEnd,
                        ]
                    ];
                }

                $cursor->addDay();
            }
        }

        // 3. Añadir Reservas Reales (Cajas verdes)
        $reservas = $espacio->reservas()
            ->whereBetween('start_at', [$start, $end])
            ->where('estado', 'activa')
            ->with('asociacion')
            ->get();

        foreach ($reservas as $r) {
            $eventos[] = [
                'id' => "reserva_{$r->id}",
                'title' => '👥 ' . $r->asociacion->nombre,
                'start' => $r->start_at->format('Y-m-d\TH:i:s'),
                'end' => $r->end_at->format('Y-m-d\TH:i:s'),
                'color' => '#50cd89',
                'extendedProps' => [
                    'type' => 'reserva',
                    'reserva_id' => $r->id,
                ]
            ];
        }

        // 4. Añadir Bloqueos (Cajas rojas visuales)
        foreach ($todosBloqueos as $b) {
            $motivoTexto = is_array($b->motivo) ? ($b->motivo['es'] ?? '') : $b->motivo;

            $eventos[] = [
                'id' => "bloqueo_{$b->id}",
                'title' => '🔒 ' . $motivoTexto,
                'start' => $b->start_at->format('Y-m-d\TH:i:s'),
                'end' => $b->end_at->format('Y-m-d\TH:i:s'),
                'color' => '#f1416c',
                'extendedProps' => [
                    'type' => 'bloqueo',
                    'bloqueo_id' => $b->id,
                    'motivo' => $motivoTexto,
                    'start_at' => $b->start_at->format('Y-m-d\TH:i'),
                    'end_at' => $b->end_at->format('Y-m-d\TH:i'),
                ]
            ];
        }

        return response()->json($eventos);
    }


    // ==========================================
    // 3. CRUD DE HORARIOS (Franjas Semanales)
    // ==========================================

    public function storeHorario(Request $request, Espacio $espacio): RedirectResponse
    {
        $validated = $request->validate([
            'dias_semana' => 'required|array|min:1', // Ahora validamos un array
            'dias_semana.*' => 'integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        // Creamos una regla por cada día seleccionado
        foreach ($validated['dias_semana'] as $dia) {
            $espacio->horarios()->create([
                'dia_semana' => $dia,
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
            ]);
        }

        return back()->with('success', __('Horarios añadidos correctamente.'));
    }

    public function updateHorario(Request $request, HorarioEspacio $horario): RedirectResponse
    {
        $validated = $request->validate([
            'dia_semana' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $horario->update($validated);

        return back()->with('success', __('Horario actualizado correctamente.'));
    }

    public function destroyHorario(HorarioEspacio $horario): RedirectResponse
    {
        $horario->delete();
        return back()->with('success', __('Horario eliminado.'));
    }


    // ==========================================
    // 4. CRUD DE BLOQUEOS (Cierres Excepcionales)
    // ==========================================

    public function storeBloqueo(Request $request, Espacio $espacio): RedirectResponse
    {
        $validated = $request->validate([
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
            'motivo' => 'required|string|max:255',
        ]);

        $espacio->bloqueos()->create([
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'motivo' => [
                'es' => $validated['motivo'],
                'eu' => $validated['motivo']
            ],
        ]);

        return back()->with('success', __('Bloqueo añadido correctamente.'));
    }

    public function updateBloqueo(Request $request, BloqueoEspacio $bloqueo): RedirectResponse
    {
        $validated = $request->validate([
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
            'motivo' => 'required|string|max:255',
        ]);

        $bloqueo->update([
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'motivo' => [
                'es' => $validated['motivo'],
                'eu' => $validated['motivo']
            ],
        ]);

        return back()->with('success', __('Bloqueo actualizado correctamente.'));
    }

    public function destroyBloqueo(BloqueoEspacio $bloqueo): RedirectResponse
    {
        $bloqueo->delete();
        return back()->with('success', __('Bloqueo eliminado correctamente.'));
    }
}
