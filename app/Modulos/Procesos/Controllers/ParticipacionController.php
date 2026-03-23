<?php

namespace App\Modulos\Procesos\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Procesos\Models\{ProcesoParticipacion, OpcionProceso, ComentarioProceso};
use App\Http\Requests\Participacion\StorePropuestaRequest;
use App\Modulos\Procesos\Actions\RegistrarVotoAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParticipacionController extends Controller
{
    public function index()
    {
        $procesos = ProcesoParticipacion::with('faseActual')->latest()->paginate(9);
        return view('participacion.index', compact('procesos'));
    }

    public function show(ProcesoParticipacion $proceso)
    {
        $opciones = $proceso->opciones()
            ->visibles()
            ->with('autor')
            ->withCount('comentarios')
            ->orderByVotosSiEstaCerrado($proceso)
            ->get();

        $votosTotalesProceso = $opciones->sum('total_votos');

        return view('participacion.show', compact('proceso', 'opciones', 'votosTotalesProceso'));
    }

    public function showOpcion(ProcesoParticipacion $proceso, OpcionProceso $opcion)
    {
        if ($opcion->proceso_id !== $proceso->id || !in_array($opcion->estado, ['oficial', 'propuesta_ciudadana', 'finalista'])) {
            abort(404);
        }

        $comentarios = $opcion->comentarios()->with(['autor', 'replies.autor'])->get();

        return view('participacion.opcion', compact('proceso', 'opcion', 'comentarios'));
    }

    public function storeComentario(Request $request, ProcesoParticipacion $proceso, OpcionProceso $opcion)
    {
        $data = $request->validate([
            'cuerpo' => 'required|string|max:2000',
            'parent_id' => 'nullable|exists:comentarios_proceso,id'
        ]);

        ComentarioProceso::create(array_merge($data, [
            'proceso_id' => $proceso->id,
            'opcion_id' => $opcion->id,
            'autor_id' => auth()->id(),
            'estado' => 'visible'
        ]));

        return back()->with('success', __('Comentario publicado correctamente.'));
    }

    public function storePropuesta(StorePropuestaRequest $request, ProcesoParticipacion $proceso)
    {
        abort_unless($proceso->permite_propuestas_ciudadanas, 403);

        $propuesta = new OpcionProceso();
        $propuesta->proceso_id = $proceso->id;
        $propuesta->autor_id = auth()->id();
        $propuesta->video_url = $request->video_url;
        $propuesta->estado = 'borrador';
        $propuesta->orden_visualizacion = 999;

        // Traducciones Spatie
        $locale = app()->getLocale();
        $propuesta->setTranslation('titulo', $locale, $request->titulo);
        $propuesta->setTranslation('descripcion', $locale, $request->descripcion);

        $propuesta->save();

        // Media Library
        if ($request->hasFile('imagen')) $propuesta->addMediaFromRequest('imagen')->toMediaCollection('imagenes');
        if ($request->hasFile('documento')) $propuesta->addMediaFromRequest('documento')->toMediaCollection('documentos');

        return back()->with('success', __('¡Tu propuesta ha sido enviada a moderación!'));
    }

    public function votar(Request $request, ProcesoParticipacion $proceso, OpcionProceso $opcion, RegistrarVotoAction $registrarVotoAction)
    {
        // 1. EL CANDADO DE FECHA (El más importante)
        if ($proceso->fecha_cierre && now()->isAfter($proceso->fecha_cierre)) {
            return back()->with('error', __('El plazo de votación para este proceso ha finalizado.'));
        }

        // 2. Candado de Fase (El que ya tenías)
        if ($proceso->faseActual->codigo !== 'votacion' || $opcion->estado !== 'finalista') {
            return back()->with('error', __('Votación no permitida en este momento.'));
        }

        $yaVoto = DB::table('participantes_proceso')
            ->where('user_id', auth()->id())
            ->where('proceso_id', $proceso->id)
            ->exists();

        if ($yaVoto) {
            return back()->with('error', __('Ya has emitido tu voto secreto en este proceso.'));
        }

        $registrarVotoAction->execute($proceso, $opcion, auth()->id());

        return back()->with('success', __('¡Voto registrado con éxito!'));
    }
}
