<?php

namespace App\Modulos\Incidencias\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Incidencias\Models\{IncidenciaCategoria, EstadoIncidencia, NivelUrgencia};
use App\Modulos\Departamentos\Models\Departamento;
use App\Http\Requests\Admin\{StoreCategoriaRequest, StoreEstadoRequest, StoreUrgenciaRequest};
use App\Modulos\Incidencias\Actions\{GuardarCategoriaAction, SaveEstadoAction, SaveUrgenciaAction};
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConfiguracionIncidenciasController extends Controller
{
    public function index(): View
    {
        return view('admin.configuracion.incidencias.index', [
            'categorias'    => IncidenciaCategoria::with('departamento', 'nivelUrgencia')->get(),
            'estados'       => EstadoIncidencia::orderBy('orden_visualizacion')->get(),
            'urgencias'     => NivelUrgencia::all(),
            'departamentos' => Departamento::all()
        ]);
    }

    // --- ENTIDAD: CATEGORÍAS ---

    public function storeCategoria(StoreCategoriaRequest $request, GuardarCategoriaAction $action): RedirectResponse
    {
        $action->execute($request->validated());
        return back()->with('success', __('Categoría guardada correctamente.'));
    }

    public function updateCategoria(StoreCategoriaRequest $request, IncidenciaCategoria $categoria, GuardarCategoriaAction $action): RedirectResponse
    {
        $action->execute($request->validated(), $categoria->id);
        return back()->with('success', __('Categoría actualizada correctamente.'));
    }

    public function destroyCategoria(IncidenciaCategoria $categoria): RedirectResponse
    {
        try {
            $categoria->delete();
            return back()->with('success', __('Categoría eliminada.'));
        } catch (\Exception $e) {
            return back()->with('error', __('No se puede borrar porque está en uso.'));
        }
    }

    // --- ENTIDAD: ESTADOS ---

    public function storeEstado(StoreEstadoRequest $request, SaveEstadoAction $action): RedirectResponse
    {
        $action->execute($request->validated());
        return back()->with('success', __('Estado configurado correctamente.'));
    }

    public function updateEstado(StoreEstadoRequest $request, EstadoIncidencia $estado, SaveEstadoAction $action): RedirectResponse
    {
        $action->execute($request->validated(), $estado->id);
        return back()->with('success', __('Estado actualizado correctamente.'));
    }

    public function destroyEstado(EstadoIncidencia $estado): RedirectResponse
    {
        try {
            $estado->delete();
            return back()->with('success', __('Estado eliminado.'));
        } catch (\Exception $e) {
            return back()->with('error', __('No se puede borrar porque está en uso.'));
        }
    }

    // --- ENTIDAD: URGENCIAS ---

    public function storeUrgencia(StoreUrgenciaRequest $request, SaveUrgenciaAction $action): RedirectResponse
    {
        $action->execute($request->validated());
        return back()->with('success', __('Urgencia guardada correctamente.'));
    }

    public function updateUrgencia(StoreUrgenciaRequest $request, NivelUrgencia $urgencia, SaveUrgenciaAction $action): RedirectResponse
    {
        $action->execute($request->validated(), $urgencia->id);
        return back()->with('success', __('Urgencia actualizada correctamente.'));
    }

    public function destroyUrgencia(NivelUrgencia $urgencia): RedirectResponse
    {
        try {
            $urgencia->delete();
            return back()->with('success', __('Urgencia eliminada.'));
        } catch (\Exception $e) {
            return back()->with('error', __('No se puede borrar porque está en uso.'));
        }
    }
}
