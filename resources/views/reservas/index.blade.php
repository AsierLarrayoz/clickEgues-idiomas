@extends('layout.app')

@section('content')
<div class="mb-8 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1 class="fw-bold text-gray-900 mb-2 fs-1">{{ __('Reserva de Espacios Municipales') }}</h1>
        <div class="text-muted fw-semibold fs-6">
            {{ __('Selecciona la instalación que deseas reservar para las actividades de tu asociación.') }}
        </div>
    </div>
    
    <a href="{{ route('reservas.mis_reservas') }}" class="btn btn-light-primary rounded-pill fw-bold d-flex align-items-center">
        <i class="ki-outline ki-calendar-tick fs-3 me-2"></i> {{ __('Mis Reservas') }}
    </a>
</div>

<div class="row g-6">
    @php
        $user = auth()->user();
        $misAsociaciones = $user->asociaciones; 
        $cantidad = $misAsociaciones->count();
        
        // 1. MAGIA: Capturamos la asociación que has elegido en el select (o la primera por defecto)
        $asociacionActivaId = null;
        if ($cantidad > 0) {
            $asociacionActivaId = request('asociacion_id', $misAsociaciones->first()->id);
            $asociacion = $misAsociaciones->where('id', $asociacionActivaId)->first();
        }
    @endphp

    @if($cantidad == 1)
        <div class="col-12 mb-4">
            <div class="alert alert-dismissible bg-light-info d-flex flex-column flex-sm-row p-5 rounded-4 border-info border-dashed">
                <i class="ki-outline ki-information-5 fs-2hx text-info me-4 mb-5 mb-sm-0"></i>
                <div class="d-flex flex-column pe-0 pe-sm-10">
                    <h5 class="mb-1">{{ __('Reserva en nombre de:') }} <span class="fw-bolder text-info">{{ $asociacion->nombre }}</span></h5>
                    <span>{{ __('Todas las reservas que realices se vincularán automáticamente a esta asociación.') }}</span>
                </div>
            </div>
        </div>
    @elseif ($cantidad > 1)
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm rounded-4 bg-light-warning border border-warning border-dashed">
                <div class="card-body p-5 d-flex align-items-center justify-content-between flex-wrap gap-4">
                    <div class="d-flex align-items-center">
                        <i class="ki-outline ki-setting-4 fs-2hx text-warning me-4"></i>
                        <div>
                            <h5 class="mb-1 text-gray-900">{{ __('Estás gestionando varias asociaciones') }}</h5>
                            <span class="text-muted fw-semibold">{{ __('Selecciona bajo qué nombre deseas realizar la reserva:') }}</span>
                        </div>
                    </div>
                    <div class="min-w-200px">
                        {{-- 2. El select recarga la página con el nuevo ID --}}
                        <select class="form-select form-select-solid rounded-pill border-warning" data-control="select2" data-hide-search="true" onchange="window.location.href='?asociacion_id=' + this.value">
                            @foreach($misAsociaciones as $asoc)
                                <option value="{{ $asoc->id }}" {{ $asociacionActivaId == $asoc->id ? 'selected' : '' }}>
                                    {{ $asoc->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @forelse($espacios as $espacio)
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-elevate-up overflow-hidden">
                
                {{-- NUEVO: IMAGEN DEL ESPACIO (Clica para ampliar) --}}
                <div class="d-block w-100 position-relative" style="height: 200px; cursor: pointer;" onclick="abrirVisor('{{ $espacio->foto_url }}', '{{ addslashes($espacio->getTranslation('nombre', app()->getLocale())) }}')">
                    <div class="position-absolute top-0 w-100 h-100" style="background-image: url('{{ $espacio->foto_url }}'); background-position: center; background-size: cover; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"></div>
                    
                    {{-- Icono de lupa flotante (opcional, para indicar que es clicable) --}}
                    <div class="position-absolute top-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition-300">
                        <i class="ki-outline ki-magnifier fs-2x text-white"></i>
                    </div>
                </div>

                <div class="card-header border-0 pt-6">
                    <div class="card-title m-0 d-flex flex-column">
                        {{-- Hemos quitado el icono ki-home redondito porque ahora la foto es protagonista --}}
                        <h3 class="fw-bold text-gray-900 fs-3">{{ $espacio->getTranslation('nombre', app()->getLocale()) }}</h3>
                    </div>
                </div>
                
                <div class="card-body pb-4">
                    <p class="text-gray-600 fw-semibold fs-6 mb-5 line-clamp-3">
                        {{ $espacio->getTranslation('descripcion', app()->getLocale()) ?? __('Sin descripción disponible.') }}
                    </p>

                    <div class="d-flex flex-wrap gap-3 mb-5">
                        <div class="border border-gray-300 border-dashed rounded py-2 px-3 d-flex align-items-center">
                            <i class="ki-outline ki-time fs-3 text-gray-500 me-2"></i>
                            <div class="d-flex flex-column">
                                <span class="text-muted fw-bold fs-8">{{ __('Duración slots') }}</span>
                                <span class="text-gray-900 fw-bold fs-7">{{ $espacio->duracion_slot_minutos }} min</span>
                            </div>
                        </div>
                        <div class="border border-gray-300 border-dashed rounded py-2 px-3 d-flex align-items-center">
                            <i class="ki-outline ki-calendar-tick fs-3 text-gray-500 me-2"></i>
                            <div class="d-flex flex-column">
                                <span class="text-muted fw-bold fs-8">{{ __('Antelación mínima') }}</span>
                                <span class="text-gray-900 fw-bold fs-7">{{ $espacio->antelacion_minima_horas }}h</span>
                            </div>
                        </div>
                        <div class="border border-gray-300 border-dashed rounded py-2 px-3 d-flex align-items-center">
                            <i class="ki-outline ki-calendar-tick fs-3 text-gray-500 me-2"></i>
                            <div class="d-flex flex-column">
                                <span class="text-muted fw-bold fs-8">{{ __('Maximo horas reservable') }}</span>
                                <span class="text-gray-900 fw-bold fs-7">{{ $espacio->max_slots_reserva }}h</span>
                            </div>
                        </div>
                        <div class="border border-gray-300 border-dashed rounded py-2 px-3 d-flex align-items-center">
                            <i class="ki-outline ki-calendar-tick fs-3 text-gray-500 me-2"></i>
                            <div class="d-flex flex-column">
                                <span class="text-muted fw-bold fs-8">{{ __('Antelacion máxima') }}</span>
                                <span class="text-gray-900 fw-bold fs-7">{{ $espacio->dias_visibles_futuro }} {{ __('dias') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer border-0 pt-0 pb-6">
                    <a href="{{ route('reservas.espacios.calendario', ['espacio' => $espacio->id, 'asociacion_id' => $asociacionActivaId]) }}" class="btn btn-primary w-100 rounded-pill fw-bold">
                        <i class="ki-outline ki-calendar fs-4 me-2"></i> {{ __('Ver Disponibilidad') }}
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning d-flex align-items-center p-5 mb-10 rounded-4">
                <i class="ki-outline ki-warning fs-2hx text-warning me-4"></i>
                <div class="d-flex flex-column">
                    <h4 class="mb-1 text-warning">{{ __('No hay espacios disponibles') }}</h4>
                    <span>{{ __('En este momento el Ayuntamiento no ha habilitado ninguna instalación para su reserva.') }}</span>
                </div>
            </div>
        </div>
    @endforelse
</div>

{{-- NUEVO: MODAL VISOR DE IMAGEN --}}
<div class="modal fade" id="modal_visor_imagen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-header border-0 justify-content-end p-0 mb-3">
                <button type="button" class="btn btn-icon btn-color-white bg-dark bg-opacity-25 hover-bg-opacity-50 w-40px h-40px rounded-circle" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ki-outline ki-cross fs-2"></i>
                </button>
            </div>
            <div class="modal-body p-0 text-center">
                <img id="visor_img_src" src="" class="img-fluid rounded-4 shadow-lg" style="max-height: 80vh;" alt="Vista ampliada">
                <h3 id="visor_img_titulo" class="text-white mt-4 fw-bold text-shadow"></h3>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // NUEVO: Función para abrir el modal visor
    function abrirVisor(urlImagen, titulo) {
        document.getElementById('visor_img_src').src = urlImagen;
        document.getElementById('visor_img_titulo').innerText = titulo;
        
        var visorModal = new bootstrap.Modal(document.getElementById('modal_visor_imagen'));
        visorModal.show();
    }
</script>

{{-- Pequeños estilos para el efecto hover y sombra en el visor --}}
<style>
    .hover-opacity-100:hover { opacity: 1 !important; }
    .transition-300 { transition: all 0.3s ease; }
    .text-shadow { text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
</style>
@endsection