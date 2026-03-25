<?php

namespace App\Modulos\Reservas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Reservas\Models\Espacio;
use App\Modulos\Reservas\Models\Reserva;
use App\Modulos\Reservas\Requests\StoreReservaRequest;
use App\Modulos\Reservas\Requests\UpdateReservaRequest;
use App\Modulos\Reservas\Actions\CalcularDisponibilidadAction;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Models\TextoLegal;

class ReservaController extends Controller
{
    public function index(): View
    {
        $espacios = Espacio::where('is_active', true)->get();
        $asociacionesUsuario = auth()->user()->asociaciones();

        return view('reservas.index', compact('espacios', 'asociacionesUsuario'));
    }

    public function calendario(Request $request, Espacio $espacio): View
    {
        abort_unless($espacio->is_active, 404, 'Este espacio no está disponible.');
        abort_unless(auth()->user()->asociaciones()->exists(), 403, 'No eres responsable de ninguna asociación.');

        $minTime = $espacio->horarios()->min('start_time') ?? '08:00:00';
        $maxTime = $espacio->horarios()->max('end_time') ?? '22:00:00';

        $asociacionId = $request->query('asociacion_id');
        $editReservaId = $request->query('edit_reserva_id');
        $reservaAEditar = null;
        $initialDate = now()->toDateString();

        if ($editReservaId) {
            $reservaAEditar = Reserva::findOrFail($editReservaId);
            abort_unless(auth()->user()->asociaciones()->whereKey($reservaAEditar->asociacion_id)->exists(), 403);

            $asociacionId = $reservaAEditar->asociacion_id;
            $initialDate = Carbon::parse($reservaAEditar->start_at)->toDateString();
        }

        $instrucciones = TextoLegal::where('slug', 'instrucciones-reserva')
            ->where('is_active', true)
            ->first();

        return view('reservas.calendario', compact('espacio', 'minTime', 'maxTime', 'asociacionId', 'reservaAEditar', 'initialDate', 'instrucciones'));
    }

    public function disponibilidad(Request $request, Espacio $espacio, CalcularDisponibilidadAction $calcularDisponibilidad): JsonResponse
    {
        $eventos = $calcularDisponibilidad->execute(
            $espacio,
            $request->start,
            $request->end,
            $request->query('edit_reserva_id')
        );

        return response()->json($eventos);
    }

    public function store(StoreReservaRequest $request, Espacio $espacio): RedirectResponse
    {
        Reserva::create([
            'espacio_id' => $espacio->id,
            'asociacion_id' => $request->asociacion_id,
            'user_id' => auth()->id(),
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
            'estado' => 'activa',
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('reservas.espacios.index')->with('success', __('¡Reserva confirmada con éxito!'));
    }

    public function misReservas(): View
    {
        $reservas = Reserva::with(['espacio', 'asociacion'])
            ->whereIn('asociacion_id', auth()->user()->asociaciones()->pluck('asociaciones.id'))
            ->orderBy('start_at', 'desc')
            ->paginate(10);

        return view('reservas.mis_reservas', compact('reservas'));
    }

    public function update(UpdateReservaRequest $request, Reserva $reserva): RedirectResponse
    {
        $reserva->update($request->validated());

        return redirect()->route('reservas.mis_reservas')->with('success', __('Reserva actualizada correctamente.'));
    }

    public function destroy(Reserva $reserva): RedirectResponse
    {
        // Esto también se podría mover a un Policy o FormRequest, pero es corto.
        abort_unless(auth()->user()->asociaciones()->whereKey($reserva->asociacion_id)->exists(), 403);

        if (Carbon::parse($reserva->start_at)->isPast()) {
            return back()->with('error', __('No puedes cancelar una reserva que ya ha comenzado o finalizado.'));
        }

        $reserva->delete();

        return back()->with('success', __('Reserva cancelada con éxito.'));
    }
}
