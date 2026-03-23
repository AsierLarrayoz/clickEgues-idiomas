<?php

namespace App\Modulos\Procesos\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Procesos\Models\{ProcesoParticipacion, ParticipanteProceso, OpcionProceso, ComentarioProceso};
use Illuminate\View\View;
use Carbon\Carbon;


class EstadisticasProcesosController extends Controller
{
    /**
     * Muestra el Dashboard Global con la suma de todos los procesos.
     */
    public function global(): View
    {
        // 1. KPIs Globales
        $totalProcesos = ProcesoParticipacion::count();
        $totalVotos = ParticipanteProceso::count(); // Cada registro es un voto emitido
        $totalComentarios = ComentarioProceso::count();
        $totalPropuestas = OpcionProceso::where('autor_id', '!=', null)->count(); // Creadas por ciudadanos

        // 2. Gráfico: Evolución de votos en los últimos 7 días (Global)
        $votosPorDia = ParticipanteProceso::selectRaw('DATE(fecha_participacion) as dia, count(*) as total')
            ->where('fecha_participacion', '>=', now()->subDays(7))
            ->groupBy('dia')
            ->orderBy('dia', 'ASC')
            ->get();

        $fechasGrafico = $votosPorDia->pluck('dia')->map(fn($d) => Carbon::parse($d)->format('d/m'))->toArray();
        $totalesGrafico = $votosPorDia->pluck('total')->toArray();

        return view('admin.configuracion.procesos.estadisticas.global', compact(
            'totalProcesos',
            'totalVotos',
            'totalComentarios',
            'totalPropuestas',
            'fechasGrafico',
            'totalesGrafico'
        ));
    }

    /**
     * Muestra el Dashboard Individual de un proceso específico.
     */
    public function proceso(ProcesoParticipacion $proceso): View
    {
        // 1. KPIs del Proceso
        $totalVotos = $proceso->participantes()->count();
        $totalComentarios = $proceso->opciones()->withCount('comentarios')->get()->sum('comentarios_count');
        $opciones = $proceso->opciones()->withCount('comentarios')->orderByDesc('total_votos')->get();

        // 2. Gráfico: Votos por Opción (Ranking)
        $nombresOpciones = $opciones->map(fn($o) => mb_strimwidth($o->getTranslation('titulo', app()->getLocale()), 0, 25, '...'))->toArray();
        $votosOpciones = $opciones->pluck('total_votos')->toArray();

        // 3. Gráfico: Comentarios por Opción (Debate)
        $comentariosOpciones = $opciones->pluck('comentarios_count')->toArray();

        return view('admin.configuracion.procesos.estadisticas.proceso', compact(
            'proceso',
            'totalVotos',
            'totalComentarios',
            'opciones',
            'nombresOpciones',
            'votosOpciones',
            'comentariosOpciones'
        ));
    }
}
