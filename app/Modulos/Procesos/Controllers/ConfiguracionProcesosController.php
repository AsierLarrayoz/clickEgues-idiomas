<?php

namespace App\Modulos\Procesos\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Procesos\Models\{ProcesoParticipacion, ProcesoFase, OpcionProceso};
use App\Modulos\Procesos\Requests\{StoreProcesoRequest, StoreOpcionRequest};
use App\Modulos\Procesos\Actions\SaveOpcionAction;
use Illuminate\Http\{Request, RedirectResponse, JsonResponse};
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ConfiguracionProcesosController extends Controller
{
    // --- GESTIÓN DE PROCESOS ---

    public function index(): View
    {
        $procesos = ProcesoParticipacion::with('faseActual')->latest()->get();
        return view('admin.configuracion.procesos.index', compact('procesos'));
    }

    public function create(): View
    {
        return view('admin.configuracion.procesos.create', [
            'fases' => ProcesoFase::orderBy('orden_visualizacion')->get(),
            'idiomas' => ['es' => 'Español', 'eu' => 'Euskera']
        ]);
    }

    public function store(StoreProcesoRequest $request): RedirectResponse
    {
        $proceso = new ProcesoParticipacion($request->validated());

        // NUEVO: Guardamos el estado del interruptor (true o false)
        $proceso->permite_propuestas_ciudadanas = $request->boolean('permite_propuestas_ciudadanas');

        if ($request->hasFile('imagen_destacada')) {
            $proceso->imagen_destacada = $request->file('imagen_destacada')->store('procesos', 'public');
        }

        $proceso->save();

        return redirect()->route('admin.configuracion.participacion.procesos.index')
            ->with('success', __('Proceso creado correctamente.'));
    }

    public function edit(ProcesoParticipacion $proceso): View
    {
        $fases = ProcesoFase::orderBy('orden_visualizacion')->get();
        $idiomas = ['es' => 'Español', 'eu' => 'Euskera'];
        return view('admin.configuracion.procesos.edit', compact('proceso', 'fases', 'idiomas'));
    }

    public function update(StoreProcesoRequest $request, ProcesoParticipacion $proceso): RedirectResponse
    {
        $proceso->fill($request->validated());

        // NUEVO: Actualizamos el estado del interruptor (true o false)
        $proceso->permite_propuestas_ciudadanas = $request->boolean('permite_propuestas_ciudadanas');

        // --- MAGIA PARA SINCRONIZAR FASE MANUAL CON FECHAS ---
        if ($proceso->isDirty('fase_actual_id')) {
            // Cargamos la nueva fase para saber su código
            $nuevaFase = ProcesoFase::find($proceso->fase_actual_id);

            if ($nuevaFase) {
                // Si no le han puesto fecha explícita, le clavamos la de este mismo segundo
                switch ($nuevaFase->codigo) {
                    case 'publica':
                        if (!$proceso->fecha_fase_publica) $proceso->fecha_fase_publica = now();
                        break;
                    case 'registrados':
                        if (!$proceso->fecha_fase_registrados) $proceso->fecha_fase_registrados = now();
                        break;
                    case 'votacion':
                        if (!$proceso->fecha_fase_votacion) $proceso->fecha_fase_votacion = now();
                        break;
                    case 'cerrada':
                        if (!$proceso->fecha_cierre) $proceso->fecha_cierre = now();
                        break;
                }
            }
        }
        // -----------------------------------------------------

        if ($request->hasFile('imagen_destacada')) {
            if ($proceso->imagen_destacada) {
                Storage::disk('public')->delete($proceso->imagen_destacada);
            }
            $proceso->imagen_destacada = $request->file('imagen_destacada')->store('procesos', 'public');
        }

        $proceso->save();

        return redirect()->route('admin.configuracion.participacion.procesos.index')
            ->with('success', __('Proceso actualizado y fechas sincronizadas correctamente.'));
    }

    // --- GESTIÓN DE OPCIONES ---

    public function opciones(ProcesoParticipacion $proceso): View
    {
        $opciones = $proceso->opciones()->withCount('comentarios')->orderBy('orden_visualizacion')->get();
        $idiomas = ['es' => 'Español', 'eu' => 'Euskera'];
        return view('admin.configuracion.procesos.opciones', compact('proceso', 'opciones', 'idiomas'));
    }

    public function guardarOpcion(StoreOpcionRequest $request, ProcesoParticipacion $proceso, SaveOpcionAction $action): RedirectResponse
    {
        $action->execute($proceso, $request->validated());
        return back()->with('success', __('Opción añadida correctamente.'));
    }

    public function updateOpcion(StoreOpcionRequest $request, ProcesoParticipacion $proceso, OpcionProceso $opcion, SaveOpcionAction $action): RedirectResponse
    {
        $this->authorizeAccess($proceso, $opcion);
        $action->execute($proceso, $request->validated(), $opcion);
        return back()->with('success', __('Opción actualizada correctamente.'));
    }

    public function reordenarOpciones(Request $request, ProcesoParticipacion $proceso): JsonResponse
    {
        $request->validate(['orden.*.id' => 'exists:opciones_proceso,id']);

        foreach ($request->orden as $item) {
            OpcionProceso::where('id', $item['id'])->where('proceso_id', $proceso->id)
                ->update(['orden_visualizacion' => $item['posicion']]);
        }

        return response()->json(['success' => true]);
    }

    public function destroyOpcion(ProcesoParticipacion $proceso, OpcionProceso $opcion): RedirectResponse
    {
        $this->authorizeAccess($proceso, $opcion);
        $opcion->delete();
        return back()->with('success', __('Opción eliminada.'));
    }

    public function validarOpcion(ProcesoParticipacion $proceso, OpcionProceso $opcion): RedirectResponse
    {
        $this->authorizeAccess($proceso, $opcion);
        $opcion->update(['estado' => 'propuesta_ciudadana']);
        return back()->with('success', __('Propuesta validada.'));
    }

    private function authorizeAccess(ProcesoParticipacion $proceso, OpcionProceso $opcion): void
    {
        abort_unless($opcion->proceso_id === $proceso->id, 403);
    }
}
