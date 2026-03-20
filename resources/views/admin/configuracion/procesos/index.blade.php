@extends('layout.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Procesos de Participación') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Participación') }}</li>
            </ol>
        </nav>
    </div>
        <div class="d-flex gap-2">
        {{-- NUEVO BOTÓN DE ESTADÍSTICAS GLOBALES --}}
        <a href="{{ route('admin.configuracion.participacion.procesos.estadisticas.global') }}" class="btn btn-light-info rounded-pill d-flex align-items-center gap-2">
            <i class="ki-outline ki-chart-pie-simple fs-4"></i> {{ __('Métricas Generales') }}
        </a>

        <a href="{{ route('admin.configuracion.participacion.procesos.create') }}" class="btn btn-primary rounded-pill d-flex align-items-center gap-2">
            <i class="ki-outline ki-plus fs-4"></i> {{ __('Nuevo Proceso') }}
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 fs-7">
                <thead>
                    <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                        <th class="px-5 py-4">{{ __('Proceso') }}</th>
                        <th class="py-4">{{ __('Fase Actual') }}</th>
                        <th class="py-4 d-none d-md-table-cell">{{ __('Cierre de Votación') }}</th>
                        <th class="py-4 px-5 text-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($procesos as $proceso)
                    <tr class="border-bottom border-gray-100">
                        <td class="px-5 py-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-40px rounded-2 bg-light flex-shrink-0 d-flex align-items-center justify-content-center">
                                    <i class="ki-outline ki-messages fs-3 text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-gray-800 fs-6">{{ $proceso->getTranslation('titulo', app()->getLocale()) }}</div>
                                    <div class="text-muted fs-8">{{ Str::limit($proceso->getTranslation('descripcion', app()->getLocale()), 60) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4">
                            {{-- Colores dinámicos según el código de la fase --}}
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
                            <span class="badge bg-{{ $colorFase }} bg-opacity-10 text-{{ $colorFase }} fw-bold px-3 py-2">
                                {{ $proceso->faseActual ? $proceso->faseActual->getTranslation('nombre', app()->getLocale()) : __('Sin fase') }}
                            </span>
                        </td>
                        <td class="py-4 d-none d-md-table-cell text-muted">
                            @if($proceso->fecha_cierre)
                                <i class="ki-outline ki-calendar me-1"></i> {{ $proceso->fecha_cierre->format('d/m/Y H:i') }}
                            @else
                                <span class="fst-italic">{{ __('Manual') }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-5 text-end">
                            <div class="d-flex justify-content-end gap-1">
                                {{-- Botón para ir al Constructor de Preguntas --}}
                                <a href="{{ route('admin.configuracion.participacion.procesos.opciones', $proceso) }}" class="btn btn-sm btn-light rounded-2 text-primary" title="{{ __('Constructor de Preguntas') }}">
                                    <i class="ki-outline ki-notepad-edit fs-5"></i>
                                </a>
                                {{-- Botón para Editar Datos Básicos y Fechas --}}
                                <a href="{{ route('admin.configuracion.participacion.procesos.edit', $proceso) }}" class="btn btn-sm btn-light rounded-2 text-warning" title="{{ __('Configurar Fechas y Fases') }}">
                                    <i class="ki-outline ki-setting-2 fs-5"></i>
                                </a>
                                {{-- Botón para Estadísticas Individuales --}}
                                <a href="{{ route('admin.configuracion.participacion.procesos.estadisticas.proceso', $proceso) }}" class="btn btn-sm btn-light-success rounded-2 text-success" title="{{ __('Ver Estadísticas en Tiempo Real') }}">
                                    <i class="ki-outline ki-chart-line-up fs-5"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-muted">
                            <i class="ki-outline ki-messages fs-2x d-block mb-3 text-gray-400"></i>
                            {{ __('No hay procesos de participación activos.') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection