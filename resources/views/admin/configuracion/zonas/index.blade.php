@extends('layout.app')

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/@geoman-io/leaflet-geoman-free@2.14.2/dist/leaflet-geoman.css" />
    <style>
        #map { height: 580px; width: 100%; border-radius: 12px; z-index: 1; }
        @media (max-width: 991px) { #map { height: 350px; } }
        .sticky-map { position: sticky; top: 88px; }
    </style>
@endsection

@section('content')

{{-- Page header --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Zonificación GIS') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Zonas') }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-6">

    {{-- Columna izquierda: formulario + tabla --}}
    <div class="col-lg-5 d-flex flex-column gap-6">

        {{-- Formulario --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-0 pt-5 pb-0 d-flex align-items-center justify-content-between">
                <h5 class="fw-bold text-gray-900 mb-0" id="form-title">{{ __('Nueva Zona') }}</h5>
                <button type="button" class="btn btn-sm btn-light rounded-2 d-none" id="btn-cancel-edit" onclick="resetForm()">
                    {{ __('Cancelar') }}
                </button>
            </div>
            <div class="card-body pt-4">
                <form id="zona-form" action="{{ route('admin.configuracion.zonas.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">
                    <input type="hidden" name="poligono_wkt" id="poligono_wkt" required>

                    {{-- Nombre multiidioma --}}
                    <div class="fv-row mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Nombre de la Zona') }}</label>
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent">
                            @foreach($idiomas as $codigo => $idioma)
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary px-3 d-flex align-items-center {{ $loop->first ? 'active' : '' }}"
                                    data-bs-toggle="tab" href="#tab_zona_{{ $codigo }}">
                                        {{ strtoupper($codigo) }}
                                        <span class="badge badge-circle badge-danger w-8px h-8px ms-2 d-none"
                                            data-tab-lang="{{ $codigo }}"
                                            data-bs-toggle="tooltip"
                                            title="{{ __('Falta la traducción al') }} {{ $idioma }}"></span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="tab-content">
                            @foreach($idiomas as $codigo => $idioma)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab_zona_{{ $codigo }}" role="tabpanel">
                                    <input type="text" name="nombre[{{ $codigo }}]" id="input_nombre_{{ $codigo }}"
                                        class="form-control form-control-solid"
                                        placeholder="{{ __('Nombre en') }} {{ $idioma }}"
                                        data-placeholder="{{ __('Nombre en') }} {{ $idioma }}"
                                        {{ $loop->first ? 'required' : '' }} />
                                    <div class="text-muted fs-8 mt-2 d-none" id="aviso_ref_zona_{{ $codigo }}">
                                        <i class="ki-outline ki-information-5 fs-7 text-danger me-1"></i>
                                        {{ __('Se muestra el texto en otro idioma como referencia. Añade la traducción para completar el registro.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Color --}}
                    <div class="fv-row mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Color del polígono') }}</label>
                        <input type="color" name="color_hex" id="color_hex"
                            class="form-control form-control-solid h-45px cursor-pointer" value="#3b82f6" required />
                    </div>

                    {{-- Estado mapa --}}
                    <div class="notice d-flex align-items-center bg-light-primary rounded border-primary border border-dashed mb-5 p-3 gap-3">
                        <i class="ki-outline ki-map fs-2x text-primary flex-shrink-0"></i>
                        <div class="fw-semibold fs-7 text-gray-700" id="map-status">
                            {{ __('Dibuja el polígono en el mapa usando la herramienta de la izquierda.') }}
                        </div>
                    </div>

                    {{-- Footer formulario --}}
                    <div class="d-flex align-items-center justify-content-between border-top pt-4">
                        <label class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked />
                            <span class="form-check-label fw-semibold fs-7">{{ __('Activa') }}</span>
                        </label>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-6" id="btn-submit">
                            {{ __('Guardar Zona') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabla zonas --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 fs-7">
                        <thead>
                            <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                                <th class="px-5 py-4">{{ __('Zona') }}</th>
                                <th class="py-4 px-5 text-end">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($zonas as $zona)
                            <tr class="border-bottom border-gray-100">
                                <td class="px-5 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="rounded-circle flex-shrink-0 border border-2 border-white shadow-sm"
                                            style="width:14px; height:14px; background:{{ $zona->color_hex ?? '#3b82f6' }};"></span>
                                        <span class="fw-semibold text-gray-800">{{ $zona->getTranslation('nombre', app()->getLocale()) }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-5 text-end">
                                    <button type="button" class="btn btn-sm btn-light rounded-2 me-1"
                                        data-nombres="{{ json_encode($zona->getTranslations('nombre')) }}"
                                        onclick='editZona({{ $zona->id }}, JSON.parse(this.getAttribute("data-nombres")), `{!! $zona->poligono_wkt !!}`, {{ $zona->is_active ? "true" : "false" }}, "{{ $zona->color_hex }}")'>
                                        <i class="ki-outline ki-pencil fs-6 text-warning"></i>
                                    </button>
                                    <form action="{{ route('admin.configuracion.zonas.destroy', $zona->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('{{ __('¿Borrar esta zona?') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light rounded-2">
                                            <i class="ki-outline ki-trash fs-6 text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center py-8 text-muted fs-7">
                                    <i class="ki-outline ki-map fs-2x d-block mb-2 text-gray-400"></i>
                                    {{ __('No hay zonas creadas todavía.') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- Mapa --}}
    <div class="col-lg-7">
        <div class="sticky-map">
            <div id="map" class="shadow-sm"></div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/@geoman-io/leaflet-geoman-free@2.14.2/dist/leaflet-geoman.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wicket/1.3.8/wicket.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wicket/1.3.8/wicket-leaflet.min.js"></script>

    <script>
        let map, drawnItems = new L.FeatureGroup(), displayItems = new L.FeatureGroup();
        const defaultCenter = [42.8122, -1.5975];

        document.addEventListener('DOMContentLoaded', () => {
            map = L.map('map').setView(defaultCenter, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
            map.addLayer(displayItems);
            map.addLayer(drawnItems);

            map.pm.addControls({
                position: 'topleft',
                drawMarker: false, drawCircleMarker: false, drawPolyline: false,
                drawRectangle: false, drawCircle: false, drawText: false,
                editMode: true, dragMode: false, cutPolygon: false, removalMode: true,
            });

            map.on('pm:drawstart', () => drawnItems.clearLayers());
            map.on('pm:create', e => {
                drawnItems.addLayer(e.layer);
                updateWKT(e.layer);
                e.layer.on('pm:edit', () => updateWKT(e.layer));
            });

            cargarZonasExistentes();
        });

        function updateWKT(layer) {
            let wkt = new Wkt.Wkt();
            wkt.fromObject(layer);
            document.getElementById('poligono_wkt').value = wkt.write();
            document.getElementById('map-status').innerHTML = '<span class="text-success fw-bold"><i class="ki-outline ki-check-circle fs-5 me-1"></i>{{ __("¡Polígono registrado!") }}</span>';
        }

        function cargarZonasExistentes() {
            const zonas = {!! json_encode($zonas) !!} || [];
            zonas.forEach(zona => {
                if (!zona.poligono_wkt) return;
                let wkt = new Wkt.Wkt();
                wkt.read(zona.poligono_wkt);
                let poly = wkt.toObject({ color: zona.color_hex || '#3b82f6', weight: 2, fillOpacity: 0.35 });
                poly.bindPopup(`<b>${zona.nombre}</b>`);
                displayItems.addLayer(poly);
            });
            if (zonas.length > 0) map.fitBounds(displayItems.getBounds());
        }

        function editZona(id, nombres, wktString, is_active, color_hex) {
            document.getElementById('form-title').innerText = '{{ __("Editar Zona") }}';
            document.getElementById('zona-form').action = `/admin/configuracion/zonas/${id}`;
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('poligono_wkt').value = wktString;
            document.getElementById('is_active').checked = is_active;
            document.getElementById('color_hex').value = color_hex || '#3b82f6';
            document.getElementById('btn-submit').innerText = '{{ __("Actualizar Zona") }}';
            document.getElementById('btn-cancel-edit').classList.remove('d-none');
            document.getElementById('map-status').innerText = '{{ __("Puedes modificar los vértices del polígono.") }}';

            Object.entries(nombres || {}).forEach(([codigo, valor]) => {
                const input = document.getElementById('input_nombre_' + codigo);
                if (input) input.value = valor;
            });

            actualizarBadgesZona(nombres);

            drawnItems.clearLayers();
            displayItems.clearLayers();
            cargarZonasExistentes();

            let wkt = new Wkt.Wkt();
            wkt.read(wktString);
            let editablePoly = wkt.toObject({ color: color_hex || '#f1416c', weight: 3, fillOpacity: 0.5 });
            drawnItems.addLayer(editablePoly);
            map.fitBounds(editablePoly.getBounds());
            editablePoly.on('pm:edit', () => updateWKT(editablePoly));
            editablePoly.pm.enable();
        }

        function resetForm() {
            document.getElementById('form-title').innerText = '{{ __("Nueva Zona") }}';
            document.getElementById('zona-form').action = '{{ route("admin.configuracion.zonas.store") }}';
            document.getElementById('form-method').value = 'POST';
            document.getElementById('zona-form').reset();
            document.getElementById('btn-submit').innerText = '{{ __("Guardar Zona") }}';
            document.getElementById('btn-cancel-edit').classList.add('d-none');
            document.getElementById('map-status').innerText = '{{ __("Dibuja el polígono en el mapa.") }}';
            drawnItems.clearLayers();
            map.setView(defaultCenter, 13);

            actualizarBadgesZona({});

            const firstTab = document.querySelector('#zona-form .nav-link');
            if (firstTab) new bootstrap.Tab(firstTab).show();
        }

        function actualizarBadgesZona(traducciones) {
            const refTexto = Object.values(traducciones).find(t => t && t.trim() !== '') ?? '';

            // Recorremos todos los badges del formulario de zona
            document.querySelectorAll('#zona-form [data-tab-lang]').forEach(badge => {
                const lang  = badge.dataset.tabLang;
                const valor = traducciones[lang] ?? '';
                const aviso = document.getElementById(`aviso_ref_zona_${lang}`);
                const input = document.getElementById(`input_nombre_${lang}`);
                const falta = !valor || valor.trim() === '';

                // Badge
                badge.classList.toggle('d-none', !falta);

                // Placeholder de referencia + aviso
                if (falta && refTexto) {
                    input?.setAttribute('placeholder', refTexto);
                    aviso?.classList.remove('d-none');
                } else {
                    input?.setAttribute('placeholder', input?.dataset.placeholder ?? '');
                    aviso?.classList.add('d-none');
                }
            });

            document.querySelectorAll('#zona-form [data-bs-toggle="tooltip"]').forEach(el => {
                bootstrap.Tooltip.getOrCreateInstance(el);
            });
        }

    </script>
@endsection