@extends('layout.app')

@section('content')
<div class="container-xxl py-10">
    
    {{-- Cabecera --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-10">
        <div>
            <h1 class="fw-bold text-gray-900 mb-2 fs-2 d-flex align-items-center gap-3">
                <i class="ki-outline ki-notepad-bookmark fs-1 text-primary"></i> 
                {{ __('Mis Incidencias') }}
            </h1>
            <div class="text-muted fw-semibold fs-6">{{ __('Haz seguimiento de los reportes que has enviado al Ayuntamiento.') }}</div>
            <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-muted text-hover-primary">{{ __('Volver al home') }}</a></li>
            </ol>
        </nav>
        </div>
        <div>
            <a href="{{ route('incidencias.create') }}" class="btn btn-primary rounded-pill d-flex align-items-center gap-2 shadow-sm">
                <i class="ki-outline ki-plus fs-4"></i> {{ __('Reportar Nueva') }}
            </a>
        </div>
    </div>

    {{-- Grid de Tarjetas --}}
    <div class="row g-6">
        @forelse($incidencias as $incidencia)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 timefox-card-hover">
                    <div class="card-body p-6 d-flex flex-column">
                        
                        {{-- Top: Código y Estado --}}
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <span class="badge badge-light fw-bold text-gray-600 px-3 py-2 rounded-2 fs-8">
                                <i class="ki-outline ki-barcode fs-7 me-1"></i> {{ $incidencia->codigo }}
                            </span>
                            
                            {{-- El color del badge depende del color que le hayas puesto en BD, si no, uno por defecto --}}
                            <span class="badge px-3 py-2 rounded-2 fs-8 text-white" 
                                  style="background-color: {{ $incidencia->estado->color_hex ?? '#0095F6' }};">
                                {{ $incidencia->estado->getTranslation('nombre', app()->getLocale(), true) ?? __('Pendiente') }}
                            </span>
                        </div>

                        {{-- Middle: Título y Categoría --}}
                        <div class="mb-5 flex-grow-1">
                            <h4 class="fw-bold text-gray-800 mb-2 fs-5 line-clamp-2">
                                {{ $incidencia->titulo }}
                            </h4>
                            <div class="d-flex align-items-center text-muted fw-semibold fs-7 mt-2">
                                <i class="ki-outline ki-tag fs-6 me-2 text-primary"></i>
                                {{ $incidencia->categoria->getTranslation('nombre', app()->getLocale(), true) ?? '—' }}
                            </div>
                            <div class="d-flex align-items-center text-muted fw-semibold fs-7 mt-2">
                                <i class="ki-outline ki-calendar fs-6 me-2"></i>
                                {{ $incidencia->created_at->format('d/m/Y') }} &middot; {{ $incidencia->created_at->diffForHumans() }}
                            </div>
                        </div>

                        {{-- Bottom: Botón ver detalles --}}
                        <div class="pt-4 border-top border-gray-100">
                            <a href="{{ route('incidencias.mis_incidencias.show', $incidencia->id) }}" class="btn btn-sm btn-light-primary w-100 fw-bold rounded-pill d-flex justify-content-center align-items-center gap-2">
                                {{ __('Ver detalles') }} <i class="ki-outline ki-arrow-right fs-5"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            {{-- Empty State (Si no tiene incidencias) --}}
            <div class="col-12">
                <div class="card border border-dashed border-gray-300 shadow-none rounded-4 bg-light">
                    <div class="card-body text-center p-10">
                        <i class="ki-outline ki-geolocation fs-4x text-gray-400 mb-4 d-block"></i>
                        <h3 class="fw-bold text-gray-800 mb-2">{{ __('No tienes incidencias reportadas') }}</h3>
                        <p class="text-muted fw-semibold fs-6 mb-6">{{ __('Si ves algo roto o que necesita arreglo en tu barrio, ¡avísanos!') }}</p>
                        <a href="{{ route('incidencias.create') }}" class="btn btn-primary rounded-pill px-6">
                            {{ __('Crear mi primer reporte') }}
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>

{{-- Pequeño CSS para el efecto de la tarjeta --}}
@section('styles')
<style>
    .timefox-card-hover {
        transition: all 0.2s ease-in-out;
    }
    .timefox-card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.08) !important;
    }
    /* Para que los títulos muy largos no rompan la tarjeta */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
</style>
@endsection
@endsection