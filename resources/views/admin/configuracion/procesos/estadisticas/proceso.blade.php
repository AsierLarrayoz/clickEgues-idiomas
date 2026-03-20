@extends('layout.app')

@section('content')
<div class="container-xxl py-10">
    
    {{-- Cabecera --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-10">
        <div>
            <h1 class="fw-bolder text-dark mb-2 fs-2x">
                <i class="ki-outline ki-chart-line-up fs-1 text-success me-2"></i> {{ __('Métricas del Proceso') }}
            </h1>
            <div class="text-muted fw-semibold fs-5">{{ $proceso->getTranslation('titulo', app()->getLocale()) }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.configuracion.participacion.procesos.index') }}" class="btn btn-light rounded-pill d-flex align-items-center gap-2">
                <i class="ki-outline ki-arrow-left fs-4"></i> {{ __('Volver') }}
            </a>
            {{-- Botón Placeholder para futura exportación --}}
            <button type="button" class="btn btn-secondary rounded-pill d-flex align-items-center gap-2 opacity-50 cursor-not-allowed" title="{{ __('Disponible próximamente') }}">
                <i class="ki-outline ki-file-down fs-4"></i> {{ __('Exportar PDF') }}
            </button>
        </div>
    </div>

    {{-- 1. TARJETAS KPI DEL PROCESO --}}
    <div class="row g-5 g-xl-8 mb-10">
        <div class="col-sm-4">
            <div class="card bg-light-success border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-8 d-flex align-items-center gap-5">
                    <i class="ki-outline ki-check-square fs-3x text-success"></i>
                    <div>
                        <div class="text-success fw-bolder fs-2tx mb-1">{{ $totalVotos }}</div>
                        <div class="text-success fw-semibold fs-6 text-uppercase">{{ __('Votos Totales') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card bg-light-primary border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-8 d-flex align-items-center gap-5">
                    <i class="ki-outline ki-messages fs-3x text-primary"></i>
                    <div>
                        <div class="text-primary fw-bolder fs-2tx mb-1">{{ $totalComentarios }}</div>
                        <div class="text-primary fw-semibold fs-6 text-uppercase">{{ __('Comentarios en Debate') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card bg-light-warning border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-8 d-flex align-items-center gap-5">
                    <i class="ki-outline ki-abstract-26 fs-3x text-warning"></i>
                    <div>
                        <div class="text-warning fw-bolder fs-2tx mb-1">{{ count($nombresOpciones) }}</div>
                        <div class="text-warning fw-semibold fs-6 text-uppercase">{{ __('Opciones Finalistas') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-5 g-xl-8">
        {{-- 2. GRÁFICO: Ranking de Votos --}}
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-0 pt-8 px-8">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 text-dark mb-1">{{ __('Ranking de Votación') }}</span>
                        <span class="text-muted fw-semibold fs-6">{{ __('Votos acumulados por cada opción') }}</span>
                    </h3>
                </div>
                <div class="card-body p-8">
                    @if(count($nombresOpciones) > 0)
                        <div id="grafico_ranking" style="height: 350px;"></div>
                    @else
                        <div class="text-center py-10 text-muted">{{ __('No hay datos de votación todavía.') }}</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- 3. GRÁFICO: Intensidad de Debate (Comentarios) --}}
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header border-0 pt-8 px-8">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 text-dark mb-1">{{ __('Intensidad del Debate') }}</span>
                        <span class="text-muted fw-semibold fs-6">{{ __('Comentarios por opción') }}</span>
                    </h3>
                </div>
                <div class="card-body p-8 d-flex justify-content-center align-items-center">
                    @if(array_sum($comentariosOpciones) > 0)
                        <div id="grafico_debate" class="w-100"></div>
                    @else
                        <div class="text-center py-10 text-muted">{{ __('Aún no hay comentarios.') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    const nombres = @json($nombresOpciones);
    const votos = @json($votosOpciones);
    const comentarios = @json($comentariosOpciones);

    // Gráfico 1: Ranking de Votos (Barras Horizontales)
    if (document.getElementById('grafico_ranking') && nombres.length > 0) {
        const optionsRanking = {
            series: [{ name: '{{ __("Votos") }}', data: votos }],
            chart: { type: 'bar', height: 350, toolbar: { show: false }, fontFamily: 'inherit' },
            plotOptions: { bar: { borderRadius: 4, horizontal: true, distributed: true, dataLabels: { position: 'bottom' } } },
            colors: ['#008FFB', '#00E396', '#FEB019', '#FF4560', '#775DD0'],
            dataLabels: { 
                enabled: true, textAnchor: 'start', style: { colors: ['#fff'] },
                formatter: function (val, opt) { return opt.w.globals.labels[opt.dataPointIndex] + ":  " + val; },
                offsetX: 0
            },
            xaxis: { categories: nombres, labels: { style: { colors: '#A1A5B7' } } },
            yaxis: { labels: { show: false } },
            tooltip: { theme: 'light' }
        };
        new ApexCharts(document.getElementById('grafico_ranking'), optionsRanking).render();
    }

    // Gráfico 2: Intensidad de Debate (Donut)
    if (document.getElementById('grafico_debate') && comentarios.reduce((a, b) => a + b, 0) > 0) {
        const optionsDebate = {
            series: comentarios,
            labels: nombres,
            chart: { type: 'donut', width: '100%', fontFamily: 'inherit' },
            colors: ['#008FFB', '#00E396', '#FEB019', '#FF4560', '#775DD0'],
            dataLabels: { enabled: false },
            legend: { show: false },
            tooltip: { theme: 'light' },
            stroke: { width: 0 }
        };
        new ApexCharts(document.getElementById('grafico_debate'), optionsDebate).render();
    }
});
</script>
@endsection