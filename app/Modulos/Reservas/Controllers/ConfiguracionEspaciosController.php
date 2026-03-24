<?php

namespace App\Modulos\Reservas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Reservas\Models\Espacio;
use App\Modulos\Reservas\Models\HorarioEspacio;
use App\Modulos\Reservas\Models\BloqueoEspacio;
use App\Modulos\Reservas\Actions\GenerarEventosAdminAction;
use App\Modulos\Reservas\Requests\StoreEspacioRequest;
use App\Modulos\Reservas\Requests\UpdateEspacioRequest;
use App\Modulos\Reservas\Requests\StoreHorarioRequest;
use App\Modulos\Reservas\Requests\UpdateHorarioRequest; // ← Inyectado
use App\Modulos\Reservas\Requests\StoreBloqueoEspacioRequest;
use App\Modulos\Reservas\Requests\UpdateBloqueoEspacioRequest; // ← Inyectado
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ConfiguracionEspaciosController extends Controller
{
    // 1. CRUD DEL ESPACIO
    public function index(): View
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);
        $espacios = Espacio::all();
        $idiomas = ['es' => 'Castellano', 'eu' => 'Euskera'];

        return view('admin.espacios.index', compact('espacios', 'idiomas'));
    }

    public function store(StoreEspacioRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('espacios', 'public');
        }

        Espacio::create($data);

        return back()->with('success', __('Espacio creado correctamente.'));
    }

    public function update(UpdateEspacioRequest $request, Espacio $espacio): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('foto')) {
            if ($espacio->foto) Storage::disk('public')->delete($espacio->foto);
            $data['foto'] = $request->file('foto')->store('espacios', 'public');
        }

        if ($request->input('avatar_remove') == '1' && !$request->hasFile('foto')) {
            if ($espacio->foto) Storage::disk('public')->delete($espacio->foto);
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

    // 2. CALENDARIO Y DATOS
    public function calendario(Espacio $espacio): View
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);
        $horarios = $espacio->horarios()->orderBy('dia_semana')->orderBy('start_time')->get();

        return view('admin.espacios.calendario', compact('espacio', 'horarios'));
    }

    public function eventos(Request $request, Espacio $espacio, GenerarEventosAdminAction $generarEventos): JsonResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        $eventos = $generarEventos->execute($espacio, $request->start, $request->end);

        return response()->json($eventos);
    }

    // 3. CRUD DE HORARIOS
    public function storeHorario(StoreHorarioRequest $request, Espacio $espacio): RedirectResponse
    {
        $validated = $request->validated();

        foreach ($validated['dias_semana'] as $dia) {
            $espacio->horarios()->create([
                'dia_semana' => $dia,
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
            ]);
        }

        return back()->with('success', __('Horarios añadidos correctamente.'));
    }

    public function updateHorario(UpdateHorarioRequest $request, HorarioEspacio $horario): RedirectResponse
    {
        // Limpiamos el código y pasamos directo lo validado
        $horario->update($request->validated());

        return back()->with('success', __('Horario actualizado correctamente.'));
    }

    public function destroyHorario(HorarioEspacio $horario): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);
        $horario->delete();
        return back()->with('success', __('Horario eliminado.'));
    }

    // 4. CRUD DE BLOQUEOS
    public function storeBloqueo(StoreBloqueoEspacioRequest $request, Espacio $espacio): RedirectResponse
    {
        $validated = $request->validated();

        $espacio->bloqueos()->create([
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'motivo' => ['es' => $validated['motivo'], 'eu' => $validated['motivo']],
        ]);

        return back()->with('success', __('Bloqueo añadido correctamente.'));
    }

    public function updateBloqueo(UpdateBloqueoEspacioRequest $request, BloqueoEspacio $bloqueo): RedirectResponse
    {
        $validated = $request->validated();

        $bloqueo->update([
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'motivo' => ['es' => $validated['motivo'], 'eu' => $validated['motivo']],
        ]);

        return back()->with('success', __('Bloqueo actualizado correctamente.'));
    }

    public function destroyBloqueo(BloqueoEspacio $bloqueo): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);
        $bloqueo->delete();
        return back()->with('success', __('Bloqueo eliminado correctamente.'));
    }
}
