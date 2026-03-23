<?php

namespace App\Modulos\Reservas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Reservas\Models\BloqueoEspacio;
use App\Modulos\Reservas\Models\Espacio;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConfiguracionBloqueosController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        $bloqueos = BloqueoEspacio::with('espacio')
            ->orderBy('start_at', 'asc')
            ->get();

        $espacios = Espacio::where('is_active', true)->get();
        $idiomas = ['es' => 'Castellano', 'eu' => 'Euskera'];

        return view('admin.configuracion.bloqueos.index', compact('bloqueos', 'espacios', 'idiomas'));
    }

    public function store(Request $request): RedirectResponse
    {
        // 1. Validamos los campos ocultos que nos ha rellenado el JS
        $validated = $request->validate([
            'espacio_id' => 'nullable|exists:espacios,id',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
            'motivo' => 'required|array',
        ]);

        // 2. Guardamos directamente
        BloqueoEspacio::create([
            'espacio_id' => $validated['espacio_id'] ?? null,
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'motivo' => $validated['motivo'],
        ]);

        return back()->with('success', __('Festivo/Cierre registrado correctamente.'));
    }

    public function update(Request $request, BloqueoEspacio $bloqueo): RedirectResponse
    {
        // 1. Validamos los campos ocultos
        $validated = $request->validate([
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
            'motivo' => 'required|array',
        ]);

        // 2. Actualizamos directamente
        $bloqueo->update([
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'motivo' => $validated['motivo'],
        ]);

        return back()->with('success', __('Cierre actualizado correctamente.'));
    }

    public function destroy(BloqueoEspacio $bloqueo): RedirectResponse
    {
        $bloqueo->delete();
        return back()->with('success', __('Cierre eliminado.'));
    }
}
