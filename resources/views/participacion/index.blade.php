@extends('layout.app')

@section('content')
<div class="container-xxl py-10">
    
    {{-- Cabecera del Portal --}}
    <div class="text-center mb-15">
        <h1 class="fs-2hx fw-bolder text-dark mb-4">{{ __('Participación Ciudadana') }}</h1>
        <div class="fs-5 text-muted fw-semibold mx-auto" style="max-width: 600px;">
            {{ __('Decide el futuro de Egüés. Infórmate, debate y vota en los procesos participativos abiertos por tu Ayuntamiento.') }}
        </div>
    </div>

    {{-- Grid de Procesos --}}
    <div class="row g-8">
        @forelse($procesos as $proceso)
        <div class="col-md-6 col-xl-4">
            <a href="{{ route('participacion.show', $proceso) }}" class="card border-0 shadow-sm rounded-4 h-100 card-hover-primary transition-all">
                
                {{-- Imagen Destacada --}}
                <div class="card-header border-0 p-0 min-h-200px rounded-top-4" style="background-image: url('{{ $proceso->imagen_destacada ? asset('storage/'.$proceso->imagen_destacada) : asset('assets/media/stock/600x400/img-1.jpg') }}'); background-size: cover; background-position: center;">
                    
                    {{-- Badge de la Fase Actual --}}
                    @php
                        $colorFase = match($proceso->faseActual->codigo ?? '') {
                            'publica' => 'info',
                            'registrados' => 'primary',
                            'votacion' => 'success',
                            'cerrada' => 'dark',
                            default => 'secondary'
                        };
                    @endphp
                    <div class="position-absolute top-0 end-0 m-4">
                        <span class="badge bg-{{ $colorFase }} text-white fw-bold px-3 py-2 shadow-sm">
                            {{ $proceso->faseActual ? $proceso->faseActual->getTranslation('nombre', app()->getLocale()) : __('Planificación') }}
                        </span>
                    </div>
                </div>

                {{-- Contenido de la Tarjeta --}}
                <div class="card-body p-6 d-flex flex-column">
                    <h3 class="fs-4 fw-bold text-gray-900 mb-3">
                        {{ $proceso->getTranslation('titulo', app()->getLocale()) }}
                    </h3>
                    
                    <p class="text-gray-600 fs-6 mb-5 flex-grow-1">
                        {{ Str::limit(strip_tags($proceso->getTranslation('descripcion', app()->getLocale())), 120) }}
                    </p>

                    <div class="d-flex align-items-center justify-content-between mt-auto pt-4 border-top border-gray-200">
                        <div class="d-flex flex-column">
                            <span class="text-muted fs-8 fw-semibold text-uppercase">{{ __('Cierre') }}</span>
                            <span class="text-dark fw-bold fs-7">
                                {{ $proceso->fecha_cierre ? $proceso->fecha_cierre->format('d M, Y') : __('Sin definir') }}
                            </span>
                        </div>
                        <div class="btn btn-sm btn-light-primary rounded-pill fw-bold">
                            {{ __('Ver proceso') }} <i class="ki-outline ki-arrow-right fs-4 ms-1"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 bg-light text-center py-20">
                <i class="ki-outline ki-message-question fs-5x text-muted mb-5"></i>
                <h3 class="fs-2 fw-bolder text-dark mb-2">{{ __('No hay procesos activos') }}</h3>
                <p class="text-gray-500 fs-5">{{ __('En este momento no hay presupuestos participativos ni debates abiertos.') }}</p>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Paginación --}}
    <div class="d-flex justify-content-center mt-10">
        {{ $procesos->links() }}
    </div>

</div>

<style>
    /* Efecto hover suave para las tarjetas */
    .card-hover-primary:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1.5rem rgba(242, 92, 5, 0.15) !important; /* Tu color naranja */
        border-color: var(--bs-primary) !important;
    }
    .card-hover-primary:hover .btn-light-primary {
        background-color: var(--bs-primary);
        color: white !important;
    }
</style>
@endsection