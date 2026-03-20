@extends('layout.app')

@section('content')
<div class="container-xxl py-10">
    
    {{-- Botón de volver --}}
    <a href="{{ route('participacion.show', $proceso) }}" class="btn btn-sm btn-light mb-8 d-inline-flex align-items-center gap-2 rounded-pill">
        <i class="ki-outline ki-arrow-left fs-4"></i> {{ __('Volver al proceso') }}
    </a>

    <div class="row g-10">
        {{-- COLUMNA IZQUIERDA: Detalle de la Propuesta --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-10">
                @if($opcion->hasMedia('imagenes'))
                    <div class="card-header border-0 p-0 min-h-350px rounded-top-4" style="background-image: url('{{ $opcion->getFirstMediaUrl('imagenes') }}'); background-size: cover; background-position: center;">
                    </div>
                @endif
                {{-- Reproductor de Vídeo (Si existe) --}}
                @if($opcion->video_url)
                    <div class="card-body p-10 pb-0">
                        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm">
                            <iframe src="{{ $opcion->embed_video }}" title="Video de la propuesta" allowfullscreen></iframe>
                        </div>
                    </div>
                @endif
                
                <div class="card-body p-10">
                    <div class="mb-5 d-flex align-items-center gap-3">
                        @if($opcion->esOficial())
                            <span class="badge bg-light-primary text-primary fw-bold px-3 py-2"><i class="ki-outline ki-bank fs-6 me-1 text-primary"></i> {{ __('Propuesta Oficial') }}</span>
                        @else
                            <span class="badge bg-light-warning text-warning fw-bold px-3 py-2"><i class="ki-outline ki-user fs-6 me-1 text-warning"></i> {{ $opcion->autor->nombre ?? __('Ciudadano') }}</span>
                        @endif
                        <span class="text-muted fs-7">{{ $opcion->created_at->format('d/m/Y') }}</span>
                    </div>
                    @if($proceso->faseActual->codigo === 'votacion' && $opcion->estado === 'finalista')
                        <div class="alert bg-light-success border border-success border-dashed d-flex flex-column flex-sm-row align-items-center justify-content-between p-5 mb-8 rounded-4 gap-4">
                            <div class="d-flex flex-column text-center text-sm-start">
                                <h4 class="fw-bold text-success mb-1"><i class="ki-outline ki-check-circle fs-3 me-1 text-success"></i> {{ __('Fase de Votación Abierta') }}</h4>
                                <span class="text-success">{{ __('Esta es una de las opciones finalistas. ¿Quieres darle tu apoyo?') }}</span>
                            </div>
                            
                            <div class="flex-shrink-0">
                                @auth
                                    @php
                                        // Comprobamos si ya participó usando tu tabla
                                        $yaVoto = \Illuminate\Support\Facades\DB::table('participantes_proceso')
                                            ->where('user_id', auth()->id())
                                            ->where('proceso_id', $proceso->id)
                                            ->exists();
                                    @endphp
                                    
                                    @if($yaVoto)
                                        <button class="btn btn-secondary rounded-pill fw-bold w-100" disabled>
                                            <i class="ki-outline ki-lock-2 fs-4"></i> {{ __('Ya has votado en este proceso') }}
                                        </button>
                                    @else
                                        <form action="{{ route('participacion.opcion.votar', [$proceso, $opcion]) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-success rounded-pill fw-bolder px-8 py-3 shadow-sm w-100" onclick="return confirm('{{ __('¿Seguro que quieres votar por esta opción? El voto es secreto y definitivo.') }}')">
                                                <i class="ki-outline ki-like fs-2"></i> {{ __('¡Votar por esta propuesta!') }}
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-success rounded-pill fw-bold w-100">
                                        <i class="ki-outline ki-user fs-4"></i> {{ __('Inicia sesión para votar') }}
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endif

                    <h1 class="text-dark fw-bolder fs-1 mb-6">
                        {{ $opcion->getTranslation('titulo', app()->getLocale()) }}
                    </h1>
                    
                    <div class="fs-5 text-gray-700 fw-semibold mb-8" style="line-height: 1.8;">
                        {!! nl2br(e($opcion->getTranslation('descripcion', app()->getLocale()))) !!}
                    </div>

                    {{-- Documentos Adjuntos --}}
                    @if($opcion->hasMedia('documentos'))
                        <h4 class="fw-bold text-dark mb-4 mt-10">{{ __('Documentos Adjuntos') }}</h4>
                        <div class="d-flex flex-column gap-3">
                            @foreach($opcion->getMedia('documentos') as $doc)
                                <a href="{{ $doc->getUrl() }}" target="_blank" class="d-flex align-items-center p-4 rounded-3 border border-dashed border-primary bg-light-primary text-hover-primary transition-all">
                                    <i class="ki-outline ki-file fs-2x text-primary me-4"></i>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold fs-6 text-gray-800">{{ $doc->name }}</span>
                                        <span class="text-muted fs-8">{{ round($doc->size / 1024, 2) }} KB</span>
                                    </div>
                                    <i class="ki-outline ki-download fs-3 ms-auto text-primary"></i>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: Debate y Comentarios --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header border-bottom-0 pt-7 pb-2">
                    <h3 class="card-title fw-bold text-gray-800 m-0">
                        <i class="ki-outline ki-messages fs-2 me-2 text-primary"></i> {{ __('Debate Ciudadano') }}
                    </h3>
                </div>
                
                <div class="card-body p-7">
                    
                    {{-- Formulario para comentar --}}
                    @auth
                        <form action="{{ route('participacion.opcion.comentar', [$proceso, $opcion]) }}" method="POST" class="mb-10">
                            @csrf
                            <textarea name="cuerpo" class="form-control form-control-solid mb-3" rows="3" placeholder="{{ __('Escribe tu opinión aquí...') }}" required></textarea>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary rounded-pill btn-sm fw-bold">{{ __('Publicar Comentario') }}</button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-dismissible bg-light-warning border border-warning border-dashed d-flex flex-column flex-sm-row p-5 mb-10">
                            <i class="ki-outline ki-shield-cross fs-2hx text-warning me-4 mb-5 mb-sm-0"></i>
                            <div class="d-flex flex-column pe-0 pe-sm-10">
                                <h5 class="mb-1">{{ __('Identificación necesaria') }}</h5>
                                <span><a href="{{ route('login') }}" class="fw-bold text-warning text-hover-primary">{{ __('Inicia sesión') }}</a> {{ __('para poder participar en el debate.') }}</span>
                            </div>
                        </div>
                    @endauth 

                    {{-- Lista de Comentarios --}}
                    <div class="d-flex flex-column gap-6">
                        @forelse($comentarios as $comentario)
                            <div class="d-flex flex-column border-bottom border-gray-200 pb-5">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="symbol symbol-35px symbol-circle me-3">
                                        <div class="symbol-label bg-light-primary text-primary fw-bold">{{ substr($comentario->autor->nombre ?? 'U', 0, 1) }}</div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-gray-800 fs-7">{{ $comentario->autor->nombre ?? __('Usuario eliminado') }}</span>
                                        <span class="text-muted fs-8">{{ $comentario->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="text-gray-700 fs-6 ms-12">
                                    {{ $comentario->cuerpo }}
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-5">
                                <i class="ki-outline ki-message-text-2 fs-2x mb-2 d-block text-gray-400"></i>
                                {{ __('Sé el primero en dar tu opinión.') }}
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection