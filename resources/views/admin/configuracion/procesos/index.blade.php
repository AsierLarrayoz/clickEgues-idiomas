@extends('layout.app')

@section('content')
{{-- Cabecera Responsiva --}}
<div class="d-flex flex-column flex-sm-row flex-wrap align-items-start align-items-sm-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Procesos de Participación') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Participación') }}</li>
            </ol>
        </nav>
    </div>
    
    {{-- Botones de Acción (Ocupan 100% en móvil, tamaño normal en PC) --}}
    <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-sm-auto mt-2 mt-sm-0">
        <a href="{{ route('admin.configuracion.participacion.procesos.estadisticas.global') }}" class="btn btn-light-info rounded-pill d-flex align-items-center justify-content-center gap-2 text-nowrap">
            <i class="ki-outline ki-chart-pie-simple fs-4"></i> {{ __('Métricas Generales') }}
        </a>

        <a href="{{ route('admin.configuracion.participacion.procesos.create') }}" class="btn btn-primary rounded-pill d-flex align-items-center justify-content-center gap-2 text-nowrap">
            <i class="ki-outline ki-plus fs-4"></i> {{ __('Nuevo Proceso') }}
        </a>
    </div>
</div>

{{-- Tabla de Procesos --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed mb-0 fs-7">
                <thead>
                    <tr class="text-start bg-light text-uppercase text-muted fw-bold fs-8 tracking-wider">
                        <th class="ps-4 ps-md-5 py-3 rounded-start">{{ __('Proceso') }}</th>
                        <th class="py-3 d-none d-md-table-cell">{{ __('Fase Actual') }}</th>
                        <th class="py-3 d-none d-md-table-cell">{{ __('Cierre de Votación') }}</th>
                        <th class="py-3 pe-4 pe-md-5 text-end rounded-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($procesos as $proceso)
                    <tr class="border-bottom border-gray-100">
                        {{-- COLUMNA 1: Información del Proceso --}}
                        <td class="ps-4 ps-md-5 py-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-40px rounded-2 bg-light flex-shrink-0 d-none d-sm-flex align-items-center justify-content-center">
                                    <i class="ki-outline ki-messages fs-3 text-primary"></i>
                                </div>
                                <div class="d-flex flex-column gap-1">
                                    <span class="fw-bold text-gray-800 fs-6">{{ $proceso->getTranslation('titulo', app()->getLocale()) }}</span>
                                    <span class="text-muted fs-8 text-truncate" style="max-width: 250px;">
                                        {{ Str::limit($proceso->getTranslation('descripcion', app()->getLocale()), 60) }}
                                    </span>
                                    
                                    {{-- Solo Móvil: Fase y Cierre se muestran aquí agrupados --}}
                                    <div class="d-md-none mt-1 d-flex flex-column gap-1 align-items-start">
                                        @php
                                            $colorFase = match($proceso->faseActual->codigo ?? '') {
                                                'borrador' => 'secondary',
                                                'publica' => 'info',
                                                'registrados' => 'primary',
                                                'votacion' => 'success',
                                                'cerrada' => 'dark',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $colorFase }} bg-opacity-10 text-{{ $colorFase }} fw-bold px-2 py-1 fs-9">
                                            {{ $proceso->faseActual ? $proceso->faseActual->getTranslation('nombre', app()->getLocale()) : __('Sin fase') }}
                                        </span>
                                        
                                        <span class="text-muted fs-8">
                                            @if($proceso->fecha_cierre)
                                                <i class="ki-outline ki-calendar fs-8 me-1"></i> Cierra: {{ $proceso->fecha_cierre->format('d/m/y') }}
                                            @else
                                                <i class="ki-outline ki-setting-2 fs-8 me-1"></i> Cierre Manual
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- COLUMNA 2: Fase Actual (Solo PC) --}}
                        <td class="py-4 d-none d-md-table-cell">
                            @php
                                $colorFasePC = match($proceso->faseActual->codigo ?? '') {
                                    'borrador' => 'secondary',
                                    'publica' => 'info',
                                    'registrados' => 'primary',
                                    'votacion' => 'success',
                                    'cerrada' => 'dark',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $colorFasePC }} bg-opacity-10 text-{{ $colorFasePC }} fw-bold px-3 py-2">
                                {{ $proceso->faseActual ? $proceso->faseActual->getTranslation('nombre', app()->getLocale()) : __('Sin fase') }}
                            </span>
                        </td>

                        {{-- COLUMNA 3: Cierre de Votación (Solo PC) --}}
                        <td class="py-4 d-none d-md-table-cell text-muted">
                            @if($proceso->fecha_cierre)
                                <i class="ki-outline ki-calendar fs-6 me-1"></i> {{ $proceso->fecha_cierre->format('d/m/Y H:i') }}
                            @else
                                <span class="badge badge-light-secondary text-muted"><i class="ki-outline ki-setting-2 fs-8 me-1"></i> {{ __('Manual') }}</span>
                            @endif
                        </td>

                        {{-- COLUMNA 4: Acciones --}}
                        <td class="py-4 pe-4 pe-md-5 text-end">
                            <div class="d-flex justify-content-end gap-1 flex-nowrap">
                                <a href="{{ route('admin.configuracion.participacion.procesos.opciones', $proceso) }}" class="btn btn-icon btn-sm btn-light rounded-2 text-primary d-inline-flex align-items-center justify-content-center" title="{{ __('Constructor de Preguntas') }}" style="min-width: 32px; height: 32px;">
                                    <i class="ki-outline ki-notepad-edit fs-5 m-0"></i>
                                </a>
                                
                                <a href="{{ route('admin.configuracion.participacion.procesos.edit', $proceso) }}" class="btn btn-icon btn-sm btn-light rounded-2 text-warning d-inline-flex align-items-center justify-content-center" title="{{ __('Configurar Fechas y Fases') }}" style="min-width: 32px; height: 32px;">
                                    <i class="ki-outline ki-setting-2 fs-5 m-0"></i>
                                </a>
                                
                                <a href="{{ route('admin.configuracion.participacion.procesos.estadisticas.proceso', $proceso) }}" class="btn btn-icon btn-sm btn-light-success rounded-2 text-success d-inline-flex align-items-center justify-content-center" title="{{ __('Ver Estadísticas en Tiempo Real') }}" style="min-width: 32px; height: 32px;">
                                    <i class="ki-outline ki-chart-line-up fs-5 m-0"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-muted">
                            <div class="d-flex flex-column align-items-center justify-content-center">
                                <i class="ki-outline ki-messages fs-3x text-gray-400 mb-3"></i>
                                <span class="fs-6">{{ __('No hay procesos de participación activos.') }}</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection