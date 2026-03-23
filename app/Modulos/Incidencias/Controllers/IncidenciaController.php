<?php

namespace App\Modulos\Incidencias\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Incidencias\Models\{Incidencia, IncidenciaCategoria};
use App\Modulos\Incidencias\Requests\StoreIncidenciaRequest;
use App\Modulos\Incidencias\Actions\CreateIncidentAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IncidenciaController extends Controller
{
    /**
     * Formulario de nueva incidencia.
     */
    public function create(): View
    {
        $categorias = IncidenciaCategoria::where('is_active', true)
            ->orderBy('nombre')
            ->get();

        return view('incidencias.create', compact('categorias'));
    }

    /**
     * Procesa la creación de la incidencia usando la Action.
     */
    public function store(StoreIncidenciaRequest $request, CreateIncidentAction $action): RedirectResponse
    {
        try {
            $incidencia = $action->execute($request->validated());

            return redirect()->route('incidencias.mis_incidencias')
                ->with('success', __('Incidencia registrada. Código: :codigo', ['codigo' => $incidencia->codigo]));
        } catch (\Exception $e) {
            return back()->with('error', __('Error: ') . $e->getMessage())->withInput();
        }
    }

    /**
     * Listado personal del ciudadano.
     */
    public function misIncidencias(): View
    {
        $incidencias = Incidencia::with(['categoria', 'estado'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('incidencias.mis-incidencias', compact('incidencias'));
    }

    /**
     * Detalle de la incidencia y sus mensajes públicos.
     */
    public function show(int $id): View
    {
        $incidencia = Incidencia::with(['categoria', 'estado', 'hilos.autor'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        $hilosPublicos = $incidencia->hilos
            ->where('es_interna', false)
            ->sortBy('created_at');

        return view('incidencias.show', compact('incidencia', 'hilosPublicos'));
    }
}
