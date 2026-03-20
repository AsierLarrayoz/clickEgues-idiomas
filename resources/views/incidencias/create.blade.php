@extends('layout.app')

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map-container {
            position: relative;
            height: 400px;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #ebedf3;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.03);
        }
        #map { height: 100%; z-index: 1; }
        
        /* Punto de mira central perfecto */
        .map-center-mark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -100%);
            z-index: 1000;
            pointer-events: none;
            filter: drop-shadow(0px 4px 4px rgba(0,0,0,0.3));
        }
    </style>
@endsection

@section('content')
<div class="container-xxl py-10">
    <div class="card timefox-card border-0 shadow-sm rounded-4">
        <div class="card-header pt-7 border-0">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder fs-2 text-dark">{{ __('Reportar Incidencia Urbana') }}</span>
                <span class="text-gray-500 mt-2 fw-semibold fs-6">{{ __('Localiza el problema en el mapa y descríbelo') }}</span>
                <span class="text-gray-500 mt-4 fw-semibold fs-6"></span>
                <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 fs-7">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-muted text-hover-primary">{{ __('Inicio') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('incidencias.mis_incidencias') }}" class="text-muted text-hover-primary">{{ __('Mis incidencias') }}</a></li>
                    <li class="breadcrumb-item active text-gray-500">{{ __('Reportar incidencia') }}</li>
                </ol>
            </nav>
            </h3>
            
            
        </div>

        <div class="card-body">
            {{-- IMPORTANTE: Añadido enctype para poder subir fotos --}}
            <form action="{{ route('incidencias.store') }}" method="POST" id="form-incidencia" enctype="multipart/form-data">
                @csrf
                
                <div class="fv-row mb-10">
                    <div class="d-flex justify-content-between align-items-end mb-3">
                        <label class="form-label fw-bolder text-dark fs-5 m-0">1. {{ __('Ubicación del problema') }} <span class="text-danger">*</span></label>
                        <button type="button" class="btn btn-sm btn-light-primary fw-bolder rounded-pill px-4" onclick="getCurrentLocation()">
                            📍 {{ __('Mi ubicación') }}
                        </button>
                    </div>
                    
                    <div id="map-container">
                        <div id="map"></div>
                        <div class="map-center-mark">
                            <span style="font-size: 40px; line-height: 1;">📍</span>
                        </div>
                    </div>
                    <div class="mt-2 text-muted fw-semibold fs-7">
                        {{ __('Mueve el mapa para situar el marcador exactamente sobre el problema.') }}
                    </div>
                    
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                </div>

                <label class="form-label fw-bolder text-dark fs-5 mb-4">2. {{ __('Detalles de la incidencia') }}</label>

                <div class="row g-9 mb-8">
                    <div class="col-md-6 fv-row">
                        <label class="required form-label fw-semibold">{{ __('Categoría') }}</label>
                        <select name="categoria_id" class="form-select bg-light border-0 py-3 @error('categoria_id') is-invalid @enderror" required>
                            <option value="">{{ __('Selecciona un tipo...') }}</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                                    {{ __($cat->nombre) }}
                                </option>
                            @endforeach
                        </select>
                        @error('categoria_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 fv-row">
                        <label class="required form-label fw-semibold">{{ __('Título corto') }}</label>
                        <input type="text" name="titulo" class="form-control bg-light border-0 py-3 @error('titulo') is-invalid @enderror" placeholder="{{ __('Ej: Farola fundida en el parque') }}" value="{{ old('titulo') }}" required />
                        @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="fv-row mb-8">
                    <label class="required form-label fw-semibold">{{ __('Descripción') }}</label>
                    <textarea name="descripcion" class="form-control bg-light border-0 py-3 @error('descripcion') is-invalid @enderror" rows="4" placeholder="{{ __('Describe brevemente lo que ocurre...') }}" required>{{ old('descripcion') }}</textarea>
                    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="fv-row mb-8">
                    <label class="form-label fw-semibold">{{ __('Detalles de dirección (Opcional)') }}</label>
                    <input type="text" name="detalles_direccion" class="form-control bg-light border-0 py-3 @error('detalles_direccion') is-invalid @enderror" placeholder="{{ __('Ej: Frente al portal número 4, junto al banco') }}" value="{{ old('detalles_direccion') }}" />
                    @error('detalles_direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- NUEVO: SECCIÓN FOTOS --}}
                <div class="fv-row mb-10">
                    <label class="form-label fw-bolder text-dark fs-5 mb-3">3. {{ __('Fotografías (Opcional)') }}</label>
                    <div class="text-muted fw-semibold fs-7 mb-3">{{ __('Adjunta hasta 3 fotos que muestren el problema.') }}</div>
                    <input type="file" name="fotos[]" class="form-control bg-light border-0 py-3 @error('fotos.*') is-invalid @enderror" accept="image/jpeg, image/png, image/webp" multiple />
                    @error('fotos.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end gap-3 border-top pt-8">
                    <a href="{{ route('dashboard') }}" class="btn btn-light fw-bolder rounded-pill px-6">{{ __('Cancelar') }}</a>
                    <button type="submit" id="btn-submit-incidencia" class="btn btn-primary fw-bolder rounded-pill px-8 shadow-sm">
                        {{ __('Enviar Reporte') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> {{-- Aseguramos que cargue SweetAlert --}}
    <script>
        let map;
        const defaultLat = 42.8122; 
        const defaultLng = -1.5975;

        document.addEventListener('DOMContentLoaded', function () {
            // Inicializar Mapa
            map = L.map('map').setView([defaultLat, defaultLng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap',
                maxZoom: 19
            }).addTo(map);

            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');

            // Si hay un old() por error de validación, usamos esas coordenadas, si no, las de por defecto
            if (!latInput.value) latInput.value = defaultLat;
            if (!lngInput.value) lngInput.value = defaultLng;
            
            // Movemos el mapa a las coordenadas iniciales (útil si recargó por error de formulario)
            map.setView([latInput.value, lngInput.value], 16);

            // Actualizar inputs al mover el mapa
            map.on('move', function () {
                const center = map.getCenter();
                latInput.value = center.lat.toFixed(6);
                lngInput.value = center.lng.toFixed(6);
            });

            // Bloqueo de doble envío del formulario
            const form = document.getElementById('form-incidencia');
            const btnSubmit = document.getElementById('btn-submit-incidencia');

            if(form) {
                form.addEventListener('submit', function() {
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm align-middle me-2"></span> {{ __("Enviando...") }}';
                });
            }
        });

        function getCurrentLocation() {
            if (navigator.geolocation) {
                Swal.fire({
                    title: '{{ __("Buscando ubicación...") }}',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                navigator.geolocation.getCurrentPosition(function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    map.setView([lat, lng], 18, {animate: true});
                    Swal.close();
                    
                }, function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: '{{ __("Error") }}',
                        text: '{{ __("No se ha podido obtener tu ubicación. Asegúrate de dar permisos al navegador.") }}',
                        confirmButtonColor: 'var(--bs-primary)'
                    });
                }, {
                    enableHighAccuracy: true,
                    timeout: 5000
                });
            } else {
                Swal.fire('Error', 'Tu navegador no soporta geolocalización', 'error');
            }
        }
    </script>
@endsection