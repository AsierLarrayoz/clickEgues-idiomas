<?php

namespace App\Modulos\Reservas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Reservas\Models\BloqueoEspacio;
use App\Modulos\Reservas\Models\Espacio;
use App\Modulos\Reservas\Requests\StoreBloqueoRequest;
use App\Modulos\Reservas\Requests\UpdateBloqueoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConfiguracionBloqueosController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        $bloqueos = BloqueoEspacio::with('espacio')->orderBy('start_at', 'asc')->get();
        $espacios = Espacio::where('is_active', true)->get();
        $idiomas = ['es' => 'Castellano', 'eu' => 'Euskera'];

        return view('admin.bloqueos.index', compact('bloqueos', 'espacios', 'idiomas'));
    }

    public function store(StoreBloqueoRequest $request): RedirectResponse
    {
        BloqueoEspacio::create($request->validated());

        return back()->with('success', __('Festivo/Cierre registrado correctamente.'));
    }

    public function update(UpdateBloqueoRequest $request, BloqueoEspacio $bloqueo): RedirectResponse
    {
        $bloqueo->update($request->validated());

        return back()->with('success', __('Cierre actualizado correctamente.'));
    }

    public function destroy(BloqueoEspacio $bloqueo): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        $bloqueo->delete();

        return back()->with('success', __('Cierre eliminado.'));
    }
}
