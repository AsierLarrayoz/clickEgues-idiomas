@extends('layout.app')

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map-readonly { height: 250px; width: 100%; border-radius: 12px; z-index: 1; }
        .photo-gallery img { object-fit: cover; height: 150px; width: 100%; border-radius: 8px; cursor: pointer; transition: 0.2s;}
        .photo-gallery img:hover { transform: scale(1.02); opacity: 0.9; }
        .card.sticky-top { 
            top: 20px; 
            z-index: 10; 
        }
    </style>
@endsection

@section('content')
<div class="container-xxl py-10">
    
    {{-- Cabecera con Código y Estado --}}
    <div class="d-flex justify-content-between align-items-center mb-8">
        <div class="d-flex flex-column">
            <h1 class="text-dark fw-bolder fs-2 mb-2">{{ __('Historial de Incidencias') }}</h1>
            <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-1">
                <li class="breadcrumb-item text-muted"><a href="{{ route('admin.gestor-incidencias.index') }}" class="text-muted text-hover-primary">{{ __('Incidencias activas') }}</a></li>
                <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
                <li class="breadcrumb-item text-dark">{{ __('Gestionar incidencia') }}</li>
            </ul>
        </div>
        <div>
            <a href="{{ route('admin.gestor-incidencias.index') }}" class="btn btn-sm btn-light mb-3">
                <i class="ki-outline ki-arrow-left"></i> {{ __('Volver al listado') }}
            </a>
            <h1 class="fw-bold text-gray-900 fs-2 d-flex align-items-center gap-3">
                {{ $incidencia->codigo }}
                <span class="badge text-white fs-6 px-4 py-2" style="background-color: {{ $incidencia->estado->color_hex ?? '#6c757d' }};">
                    {{ $incidencia->estado->getTranslation('nombre', app()->getLocale()) }}
                </span>
            </h1>
        </div>
        <div class="text-end text-muted fw-semibold fs-7">
            {{ __('Reportado el:') }} <br>
            <span class="text-gray-800 fs-6">{{ $incidencia->created_at->format('d/m/Y H:i') }}</span>
        </div>
    </div>

    <div class="row g-8">
        {{-- COLUMNA IZQUIERDA: INFORMACIÓN DE LA INCIDENCIA --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-8">
                <div class="card-body p-8">
                    
                    <h3 class="fw-bold text-gray-800 mb-2">{{ $incidencia->titulo }}</h3>
                    <div class="d-flex align-items-center text-primary fw-bold mb-6 gap-2">
                        <i class="ki-outline ki-tag fs-5"></i>
                        {{ $incidencia->categoria->nombre }}
                    </div>

                    <p class="text-gray-700 fs-5 mb-8" style="white-space: pre-line;">
                        {{ $incidencia->descripcion }}
                    </p>

                    <div class="separator separator-dashed my-8"></div>

                    {{-- MAPA --}}
                    <h4 class="fw-bold text-gray-800 mb-4">{{ __('Ubicación GPS') }}</h4>
                    <div class="mb-4 text-muted"><i class="ki-outline ki-geolocation"></i> {{ $incidencia->detalles_direccion ?? __('Sin detalles adicionales') }}</div>
                    <div id="map-readonly" class="mb-8 border border-gray-300 shadow-sm"></div>

                    {{-- FOTOS CON SPATIE MEDIA LIBRARY --}}
                    @if($incidencia->hasMedia('incidencias_fotos'))
                        <h4 class="fw-bold text-gray-800 mb-4">{{ __('Fotografías adjuntas') }}</h4>
                        <div class="row g-4 photo-gallery">
                            @foreach($incidencia->getMedia('incidencias_fotos') as $media)
                                <div class="col-md-4">
                                    <a href="{{ $media->getUrl() }}" target="_blank">
                                        <img src="{{ $media->getUrl() }}" alt="Foto evidencia" class="shadow-sm border">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            
            {{-- DATOS DEL CIUDADANO --}}
            <div class="card border-0 shadow-sm rounded-4 bg-light-primary">
                
                <div class="card-body p-6 d-flex align-items-center gap-4">
                    <div class="symbol symbol-50px symbol-circle">
                        <div class="symbol-label bg-primary text-inverse-primary fw-bold fs-3">
                            {{ strtoupper(substr($incidencia->ciudadano->name ?? 'A', 0, 1)) }}
                        </div>
                    </div>
                    <div>
                        <div class="fw-bold text-gray-900 fs-5">{{ $incidencia->ciudadano->nombre ?? __('Ciudadano Anónimo') }} {{ $incidencia->ciudadano->apellido_uno ?? '' }}</div>
                        <div class="text-muted">{{ $incidencia->ciudadano->email ?? '' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: PANEL DE GESTIÓN --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                <div class="card-header border-0 pt-6">
                    <h3 class="card-title fw-bold text-gray-900 fs-4">
                        <i class="ki-outline ki-setting-2 text-primary fs-2 me-2"></i> {{ __('Gestión de Incidencia') }}
                    </h3>
                </div>
                <div class="card-body pt-4">
                    
                    {{-- Formulario para actualizar estado --}}
                    <form action="{{ route('admin.gestor-incidencias.update_status', $incidencia->id) }}" method="POST">
                        @csrf
                        <div class="mb-6">
                            <label class="form-label fw-semibold text-gray-800 required">{{ __('Actualizar Estado') }}</label>
                            <select name="estado_id" class="form-select form-select-solid" required>
                                @foreach($estados as $estado)
                                    <option value="{{ $estado->id }}" {{ $incidencia->estado_id == $estado->id ? 'selected' : '' }}>
                                        {{ $estado->getTranslation('nombre', app()->getLocale()) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-6">
                            <label class="form-label fw-semibold text-gray-800">{{ __('Nivel de Urgencia') }}</label>
                            <select name="urgencia_id" class="form-select form-select-solid">
                                @foreach($urgencias as $urgencia)
                                    @php
                                        $selectedId = old('urgencia_id', $incidencia->urgency_level_id ?? $incidencia->categoria->urgency_level_id);
                                    @endphp
                                    
                                    <option value="{{ $urgencia->id }}" {{ $selectedId == $urgencia->id ? 'selected' : '' }}>
                                        {{ $urgencia->getTranslation('nombre', app()->getLocale()) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="form-label fw-semibold text-gray-800">{{ __('Comentario / Resolución') }}</label>
                            <textarea name="comentario" class="form-control form-control-solid" rows="4" placeholder="{{ __('Explica la resolución o el motivo del cambio de estado al ciudadano...') }}"></textarea>
                        </div>

                        <div class="mb-8 form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input" type="checkbox" name="es_interna" value="1" id="notaInterna"/>
                            <label class="form-check-label fw-semibold text-gray-700" for="notaInterna">
                                {{ __('Marcar como Nota Interna') }}
                                <div class="text-muted fs-8">{{ __('El ciudadano no verá este mensaje en su panel') }}</div>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill shadow-sm">
                            <i class="ki-outline ki-check-circle fs-3 me-2"></i> {{ __('Guardar y Notificar') }}
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Pintar el mapa de solo lectura con el pin en la posición exacta
            const lat = {{ $incidencia->latitude ?? 42.8122 }};
            const lng = {{ $incidencia->longitude ?? -1.5975 }};
            
            const map = L.map('map-readonly', {
                zoomControl: true,
                dragging: false, // El admin no necesita mover el mapa, solo ver dónde es
                scrollWheelZoom: false
            }).setView([lat, lng], 17);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);

            L.marker([lat, lng]).addTo(map)
                .bindPopup("<b>{{ __('Ubicación reportada') }}</b>").openPopup();
        });
    </script>
@endsection