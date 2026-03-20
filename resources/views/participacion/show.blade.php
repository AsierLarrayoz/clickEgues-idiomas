@extends('layout.app')

@section('content')
<div class="container-xxl py-10">
    
    {{-- Botón de volver --}}
    <a href="{{ route('participacion.index') }}" class="btn btn-sm btn-light mb-8 d-inline-flex align-items-center gap-2 rounded-pill">
        <i class="ki-outline ki-arrow-left fs-4"></i> {{ __('Volver al listado') }}
    </a>

    {{-- 1. CABECERA DEL PROCESO (Hero) --}}
    <div class="card border-0 shadow-sm rounded-4 mb-10 overflow-hidden">
        {{-- Imagen de fondo --}}
        <div class="bgi-no-repeat bgi-size-cover bgi-position-center min-h-300px" 
             style="background-image: url('{{ $proceso->imagen_destacada ? asset('storage/'.$proceso->imagen_destacada) : asset('assets/media/stock/1600x800/img-2.jpg') }}');">
        </div>
        
        <div class="card-body p-10 position-relative">
            {{-- Badge Fase Flotante --}}
            @php
                $colorFase = match($proceso->faseActual->codigo ?? '') {
                    'publica' => 'info',
                    'registrados' => 'primary',
                    'votacion' => 'success',
                    'cerrada' => 'dark',
                    default => 'secondary'
                };
            @endphp
            <div class="position-absolute top-0 end-0 translate-middle-y me-10 bg-{{ $colorFase }} text-white rounded-pill px-6 py-3 shadow-lg fw-bolder fs-5 text-uppercase">
                {{ $proceso->faseActual ? $proceso->faseActual->getTranslation('nombre', app()->getLocale()) : __('Planificación') }}
            </div>

            <h1 class="text-dark fw-bolder fs-2hx mb-4 mt-5">
                {{ $proceso->getTranslation('titulo', app()->getLocale()) }}
            </h1>
            
            <div class="fs-5 text-gray-700 fw-semibold mb-8" style="line-height: 1.6;">
                {!! nl2br(e($proceso->getTranslation('descripcion', app()->getLocale()))) !!}
            </div>

            {{-- Fechas Informativas --}}
            <div class="d-flex flex-wrap gap-5 bg-light p-5 rounded-4 border border-dashed border-gray-300">
                <div class="d-flex flex-column">
                    <span class="text-muted fw-bold fs-8 text-uppercase">{{ __('Apertura Debate') }}</span>
                    <span class="text-dark fw-bolder fs-6">
                        <i class="ki-outline ki-calendar fs-5 me-1 text-primary"></i> 
                        {{ $proceso->fecha_fase_registrados ? $proceso->fecha_fase_registrados->format('d/m/Y') : __('Por definir') }}
                    </span>
                </div>
                <div class="border-start border-gray-300 mx-2"></div>
                <div class="d-flex flex-column">
                    <span class="text-muted fw-bold fs-8 text-uppercase">{{ __('Inicio Votaciones') }}</span>
                    <span class="text-dark fw-bolder fs-6">
                        <i class="ki-outline ki-check-square fs-5 me-1 text-success"></i> 
                        {{ $proceso->fecha_fase_votacion ? $proceso->fecha_fase_votacion->format('d/m/Y') : __('Por definir') }}
                    </span>
                </div>
                <div class="border-start border-gray-300 mx-2"></div>
                <div class="d-flex flex-column">
                    <span class="text-muted fw-bold fs-8 text-uppercase">{{ __('Cierre') }}</span>
                    <span class="text-dark fw-bolder fs-6">
                        <i class="ki-outline ki-flag fs-5 me-1 text-danger"></i> 
                        {{ $proceso->fecha_cierre ? $proceso->fecha_cierre->format('d/m/Y') : __('Por definir') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. LISTADO DE OPCIONES / PROPUESTAS --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-8 gap-3">
        <h2 class="fw-bolder text-gray-900 fs-2 m-0">{{ __('Propuestas y Opciones') }}</h2>
        
        {{-- Botón para nueva propuesta --}}
        @if(in_array($proceso->faseActual->codigo ?? '', ['registrados']))
            @auth
                <button class="btn btn-primary rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modal_proponer">
                    <i class="ki-outline ki-plus fs-4"></i> {{ __('Hacer una propuesta') }}
                </button>
            @else
                <a href="{{ route('login') }}" class="btn btn-light-primary rounded-pill fw-bold">
                    <i class="ki-outline ki-user fs-4"></i> {{ __('Inicia sesión para proponer') }}
                </a>
            @endauth
        @endif
    </div>

    <div class="row g-6">
        @forelse($opciones as $opcion)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 card-hover-primary">
                {{-- Si la opción tiene imagen, la mostramos --}}
                @if($opcion->hasMedia('imagenes'))
                    <div class="card-header border-0 p-0 min-h-200px rounded-top-4" style="background-image: url('{{ $opcion->getFirstMediaUrl('imagenes', 'thumb') ?: $opcion->getFirstMediaUrl('imagenes') }}'); background-size: cover; background-position: center;">
                    </div>
                @endif
                
                <div class="card-body p-6 d-flex flex-column">
                    
                    {{-- Etiquetas: Oficial vs Ciudadana --}}
                    <div class="mb-3">
                        @if($opcion->esOficial())
                            <span class="badge bg-light-primary text-primary fw-bold fs-8 px-3 py-2">
                                <i class="ki-outline ki-bank fs-7 me-1 text-primary"></i> {{ __('Propuesta Oficial') }}
                            </span>
                        @else
                            <span class="badge bg-light-warning text-warning fw-bold fs-8 px-3 py-2">
                                <i class="ki-outline ki-user fs-7 me-1 text-warning"></i> {{ $opcion->autor->nombre ?? __('Ciudadano') }}
                            </span>
                        @endif

                        @if($opcion->estado === 'finalista')
                            <span class="badge bg-success text-white fw-bold fs-8 px-3 py-2 ms-1">
                                <i class="ki-outline ki-star fs-7 me-1 text-white"></i> {{ __('Finalista') }}
                            </span>
                        @endif
                    </div>

                    <h3 class="fs-4 fw-bold text-gray-900 mb-3">
                        {{ $opcion->getTranslation('titulo', app()->getLocale()) }}
                    </h3>
                    
                    <p class="text-gray-600 fs-6 mb-5 flex-grow-1">
                        {{ Str::limit(strip_tags($opcion->getTranslation('descripcion', app()->getLocale())), 100) }}
                    </p>

                    <div class="d-flex align-items-center justify-content-between mt-auto pt-4 border-top border-gray-200">
                        <div class="text-muted fs-7 fw-semibold">
                            <i class="ki-outline ki-messages fs-5 me-1"></i> {{ $opcion->comentarios_count }} {{ __('comentarios') }}
                        </div>
                        <button class="btn btn-sm btn-light-primary rounded-pill fw-bold">
                            <a href="{{ route('participacion.opcion.show', [$proceso, $opcion]) }}" class="btn btn-sm btn-light-primary...">{{ __('Ver detalle') }}</a>
                        </button>
                    </div>
                    {{-- LÍNEA DE RESULTADOS (SOLO SI EL PROCESO ESTÁ CERRADO Y ES FINALISTA) --}}
                    @php
                        $procesoCerrado = $proceso->fecha_cierre && now()->isAfter($proceso->fecha_cierre);
                    @endphp

                    @if($procesoCerrado && $opcion->estado === 'finalista')
                        @php
                            // Calculamos el porcentaje evitando la división por cero
                            $porcentaje = $votosTotalesProceso > 0 ? round(($opcion->total_votos / $votosTotalesProceso) * 100, 1) : 0;
                        @endphp
                        
                        <div class="mt-4 pt-4 border-top border-gray-200">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-gray-800 fs-6">
                                    <i class="ki-outline ki-like fs-5 text-primary me-1"></i> 
                                    {{ $opcion->total_votos }} {{ __('votos') }}
                                </span>
                                <span class="fw-bolder text-primary fs-6">{{ $porcentaje }}%</span>
                            </div>
                            
                            {{-- Barra de progreso --}}
                            <div class="progress h-8px bg-light-primary rounded-pill">
                                <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: {{ $porcentaje }}%" aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            {{-- Etiqueta de Ganador (Si es el primero de la lista ordenada por votos) --}}
                            @if($loop->first && $opcion->total_votos > 0)
                                <div class="mt-4 text-center">
                                    <span class="badge bg-warning text-dark fw-bolder px-4 py-2 border border-warning shadow-sm">
                                        <i class="ki-outline ki-trophy fs-4 text-dark me-1"></i> {{ __('Opción Ganadora') }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card border border-dashed border-gray-300 rounded-4 bg-light text-center py-15">
                <i class="ki-outline ki-document fs-3x text-muted mb-4"></i>
                <h4 class="fw-bolder text-gray-600">{{ __('Aún no hay propuestas publicadas') }}</h4>
                <p class="text-muted">{{ __('Las opciones de este proceso se publicarán en breve.') }}</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
{{-- Modal Nueva Propuesta Ciudadana --}}
<div class="modal fade" id="modal_proponer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('participacion.proponer', $proceso) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom px-5 py-4 bg-light-primary">
                    <h5 class="modal-title fw-bold text-primary">
                        <i class="ki-outline ki-bulb fs-2 me-2 text-primary"></i> {{ __('Nueva Propuesta Ciudadana') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-5 py-5">
                    <div class="alert alert-dismissible bg-light-info border border-info border-dashed d-flex flex-column flex-sm-row p-5 mb-8">
                        <i class="ki-outline ki-information fs-2hx text-info me-4 mb-5 mb-sm-0"></i>
                        <div class="d-flex flex-column pe-0 pe-sm-10">
                            <h5 class="mb-1">{{ __('Información Pública') }}</h5>
                            <span>{{ __('Tu propuesta será visible para todos los vecinos y podrán debatir sobre ella. El Ayuntamiento evaluará su viabilidad técnica antes de pasarla a la fase de votación.') }}</span>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Título de tu idea') }}</label>
                        <input type="text" name="titulo" class="form-control form-control-solid" required placeholder="{{ __('Ej: Instalación de un parque canino en Sarriguren') }}" />
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Explica tu propuesta') }}</label>
                        <textarea name="descripcion" class="form-control form-control-solid" rows="5" required placeholder="{{ __('Describe por qué es necesaria, a quién beneficia y cómo te la imaginas...') }}"></textarea>
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7">{{ __('Vídeo explicativo (Opcional)') }}</label>
                        <input type="url" name="video_url" class="form-control form-control-solid" placeholder="https://youtube.com/...">
                    </div>

                    <div class="row g-5">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7">{{ __('Foto (Opcional)') }}</label>
                            <input type="file" name="imagen" class="form-control form-control-solid" accept="image/*" />
                            <div class="fs-8 text-muted mt-1">{{ __('Formatos: JPG, PNG. Max: 2MB') }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7">{{ __('PDF (Opcional)') }}</label>
                            <input type="file" name="documento" class="form-control form-control-solid" accept="application/pdf" />
                            <div class="fs-8 text-muted mt-1">{{ __('Puedes adjuntar firmas, planos o presupuestos.') }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer px-5 py-4 border-top">
                    <button type="button" class="btn btn-light rounded-2" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-2">{{ __('Enviar Propuesta') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>



<style>
    .card-hover-primary:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 .5rem 1.5rem rgba(242, 92, 5, 0.15) !important;
        border-color: var(--bs-primary) !important;
    }
</style>
@endsection