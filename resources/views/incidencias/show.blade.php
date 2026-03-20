@extends('layout.app')

@section('content')
<div class="container py-10">
    {{-- Cabecera --}}
    <div class="d-flex align-items-center mb-8">
        <a href="{{ route('incidencias.mis_incidencias') }}" class="btn btn-icon btn-light-primary btn-sm me-4">
            <i class="ki-outline ki-arrow-left fs-2"></i>
        </a>
        <div>
            <h1 class="fw-bold text-gray-900 fs-2 mb-1">{{ __('Detalle de Incidencia') }}</h1>
            <div class="text-muted fw-semibold">{{ $incidencia->codigo }}</div>
        </div>
    </div>

    <div class="row g-7">
        {{-- Ficha de la incidencia --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 mb-7">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-5">
                        <span class="badge text-white px-4 py-2" style="background-color: {{ $incidencia->estado->color_hex }}">
                            {{ $incidencia->estado->getTranslation('nombre', app()->getLocale()) }}
                        </span>
                        <span class="text-muted fs-7">{{ $incidencia->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <h3 class="fw-bold text-gray-800 mb-4 fs-5">{{ $incidencia->titulo }}</h3>
                    <p class="text-gray-600 fs-7 mb-5">{{ $incidencia->descripcion }}</p>

                    {{-- Fotos si tiene --}}
                    @if($incidencia->hasMedia('incidencias_fotos'))
                        <div class="row g-3 mb-6">
                            @foreach($incidencia->getMedia('incidencias_fotos') as $media)
                                <div class="col-4">
                                    <a href="{{ $media->getUrl() }}" target="_blank">
                                        <img src="{{ $media->getUrl() }}" class="img-fluid rounded border shadow-sm" alt="foto">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Línea de Tiempo / Mensajes --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h3 class="card-title fw-bold text-gray-800">{{ __('Seguimiento y Respuesta') }}</h3>
                </div>
                <div class="card-body">
                    <div class="timeline-label">
                        @forelse($hilosPublicos as $hilo)
                            <div class="timeline-item">
                                <div class="timeline-label fw-bold text-gray-800 fs-6 w-75px">{{ $hilo->created_at->format('d M H:i') }}</div>
                                <div class="timeline-badge">
                                    <i class="fa fa-genderless text-primary fs-1"></i>
                                </div>
                                <div class="timeline-content p-3 bg-light rounded-3">
                                    <div class="text-gray-800">
                                        {{ is_array($hilo->mensaje) ? ($hilo->mensaje[app()->getLocale()] ?? '') : $hilo->mensaje }}
                                    </div>
                                    @if($hilo->antiguo_estado_id != $hilo->nuevo_estado_id)
                                        <div class="mt-2">
                                            <span class="badge badge-light-primary fs-8">{{ __('Estado cambiado a:') }} {{ $hilo->estadoNuevo->getTranslation('nombre', app()->getLocale()) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="ki-outline ki-notification-on fs-3x text-muted mb-3"></i>
                                <p class="text-muted">{{ __('Tu incidencia ha sido enviada correctamente.') }}</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection