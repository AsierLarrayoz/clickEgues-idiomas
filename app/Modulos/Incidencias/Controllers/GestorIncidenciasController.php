<?php

namespace App\Modulos\Incidencias\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Incidencias\Models\Incidencia;
use App\Modulos\Incidencias\Models\EstadoIncidencia;
use Illuminate\Http\Request;
use App\Modulos\Incidencias\Models\IncidenciaCategoria;
use App\Modulos\Incidencias\Models\NivelUrgencia;
use App\Modulos\Incidencias\Actions\UpdateIncidentStatusAction;

class GestorIncidenciasController extends Controller
{
    public function index(Request $request)
    {
        // 3 = Resuelta, 4 = Desestimada
        $idResuelta = 3;
        $idDesestimada = 4;

        $query = Incidencia::query();

        if ($request->filled('estado_id')) {
            $query->where('estado_id', $request->estado_id);
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        $query->where(function ($q) use ($idResuelta, $idDesestimada) {
            // 1. Que NO esté desestimada
            $q->where('estado_id', '!=', $idDesestimada)
                ->where(function ($sub) use ($idResuelta) {
                    // 2. Que no esté resuelta O que sea resuelta de hace menos de 7 días
                    $sub->where('estado_id', '!=', $idResuelta)
                        ->orWhere(function ($res) use ($idResuelta) {
                            $res->where('estado_id', $idResuelta)
                                ->where('updated_at', '>=', now()->subDays(7));
                        });
                });
        });

        $incidencias = $query->latest()->paginate(10);

        $estados = EstadoIncidencia::all();
        $categorias = IncidenciaCategoria::all();

        return view('admin.gestion_incidencias.index', compact('incidencias', 'estados', 'categorias'));
    }

    public function show($id)
    {
        $incidencia = Incidencia::with(['categoria', 'estado', 'ciudadano', 'media', 'hilos.autor'])
            ->findOrFail($id);

        $estados = EstadoIncidencia::orderBy('orden_visualizacion')->get();
        $categorias = IncidenciaCategoria::where('is_active', true)->get(); // Traemos todas las activas
        $urgencias = NivelUrgencia::all(); // Traemos todas las urgencias

        return view('admin.gestion_incidencias.show', compact('incidencia', 'estados', 'categorias', 'urgencias'));
    }

    // El método para que el trabajador guarde la respuesta
    // En GestorIncidenciasController.php

    public function updateStatus(Request $request, $id, UpdateIncidentStatusAction $action)
    {
        $incidencia = Incidencia::findOrFail($id);

        // 1. Validar (añade urgencia_id)
        $data = $request->validate([
            'estado_id' => 'required|exists:estados_incidencias,id',
            'urgencia_id' => 'nullable|exists:niveles_urgencia,id',
            'comentario' => 'nullable|string|max:1000',
            'es_interna' => 'nullable|boolean',
        ]);

        // 2. Si el técnico ha cambiado la urgencia, la guardamos en la incidencia
        if ($request->filled('urgencia_id')) {
            $incidencia->urgency_level_id = $request->urgencia_id;
            $incidencia->save();
        }

        // 3. Ejecutar el action normal
        $data['es_interna'] = $request->has('es_interna');
        $action->execute($incidencia, $data);

        return back()->with('success', __('Actualizado correctamente'));
    }
    public function historial(Request $request)
    {
        $idResuelta = 3;
        $idDesestimada = 4;

        $incidencias = Incidencia::where('estado_id', $idDesestimada)
            ->orWhere(function ($q) use ($idResuelta) {
                $q->where('estado_id', $idResuelta)
                    ->where('updated_at', '<', now()->subDays(7));
            })
            ->latest()
            ->paginate(20);

        return view('admin.incidencias.gestion_incidencias.historial', compact('incidencias'));
    }
}
