<?php

namespace App\Modulos\Zonas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Zonas\Models\Zona;
use App\Modulos\Asociaciones\Actions\SaveAsociacionAction;
use App\Modulos\Zonas\Requests\StoreZonaRequest;
use App\Modulos\Zonas\Actions\SaveZonaAction;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConfiguracionZonasController extends Controller
{
    public function index(): View
    {
        // Solo super-admins gestionan zonas GIS
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        $zonas = Zona::select(
            'id',
            'nombre',
            'is_active',
            'color_hex',
            DB::raw('ST_AsText(poligono) as poligono_wkt')
        )->get();

        $idiomas = ['es' => 'Castellano', 'eu' => 'Euskera'];

        return view('admin.configuracion.zonas.index', compact('zonas', 'idiomas'));
    }

    public function store(StoreZonaRequest $request, SaveZonaAction $action): RedirectResponse
    {
        $action->execute($request->validated());
        return back()->with('success', __('Zona creada correctamente.'));
    }

    public function update(StoreZonaRequest $request, Zona $zona, SaveZonaAction $action): RedirectResponse
    {
        $action->execute($request->validated(), $zona->id);
        return back()->with('success', __('Zona actualizada correctamente.'));
    }

    public function destroy(Zona $zona): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        try {
            $zona->delete();
            return back()->with('success', __('Zona eliminada.'));
        } catch (\Exception $e) {
            return back()->with('error', __('No se puede borrar porque hay incidencias vinculadas a esta zona.'));
        }
    }
}
