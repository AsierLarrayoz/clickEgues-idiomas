@php
    // Recibimos el prefijo desde el include (vacío para crear, 'edit_' para el modal de edición)
    $prefix = $prefix ?? '';
@endphp

<div class="row g-6">
    {{-- 1. Textos Multi-idioma con Pestañas --}}
    <div class="col-12">
        <h6 class="fw-bold text-gray-800 mb-4">{{ __('Datos Generales') }}</h6>
        <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
            @foreach($idiomas as $codigo => $idioma)
                <li class="nav-item">
                    <a class="nav-link {{ $loop->first ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tab" href="#kt_tab_pane_{{ $prefix }}{{ $codigo }}">
                        {{ $idioma }}
                        
                        {{-- Burbujas rojas de aviso (Ocultas por defecto con d-none) --}}
                        <span id="badge_{{ $prefix }}nombre_{{ $codigo }}" class="badge badge-circle badge-danger w-8px h-8px ms-2 d-none" data-bs-toggle="tooltip" title="{{ __('Falta traducción del nombre') }}"></span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="tab-content">
            @foreach($idiomas as $codigo => $idioma)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="kt_tab_pane_{{ $prefix }}{{ $codigo }}" role="tabpanel">
                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Nombre del Espacio') }} ({{ $idioma }})</label>
                        <input type="text" name="nombre[{{ $codigo }}]" id="{{ $prefix }}nombre_{{ $codigo }}" class="form-control form-control-solid" placeholder="{{ __('Nombre en') }} {{ $idioma }}" required />
                        
                        {{-- Aviso de referencia (Oculto por defecto) --}}
                        <div id="aviso_{{ $prefix }}nombre_{{ $codigo }}" class="text-muted fs-8 mt-2 d-none">
                            <i class="ki-outline ki-information-5 fs-7 text-danger me-1"></i> 
                            {{ __('Se muestra el texto en otro idioma como referencia.') }}
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold fs-7">{{ __('Descripción o Normas de Uso') }} ({{ $idioma }})</label>
                        <textarea name="descripcion[{{ $codigo }}]" id="{{ $prefix }}descripcion_{{ $codigo }}" class="form-control form-control-solid" rows="3" placeholder="{{ __('Descripción en') }} {{ $idioma }}"></textarea>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-12"><div class="separator my-1"></div></div>

    {{-- 2. Configuración Matemática de Reservas --}}
    <div class="col-12">
        <h6 class="fw-bold text-gray-800 mb-4">{{ __('Reglas de Reserva (Slots)') }}</h6>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold fs-7 required">{{ __('Duración del Slot (Mins)') }}</label>
        <input type="number" name="duracion_slot_minutos" id="{{ $prefix }}duracion_slot_minutos" class="form-control form-control-solid" min="5" value="30" required />
        <div class="text-muted fs-8 mt-1">{{ __('Tiempo en el que se divide el calendario.') }}</div>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold fs-7 required">{{ __('Máx. Slots por Reserva') }}</label>
        <input type="number" name="max_slots_reserva" id="{{ $prefix }}max_slots_reserva" class="form-control form-control-solid" min="1" value="4" required />
        <div class="text-muted fs-8 mt-1">{{ __('Límite de franjas seguidas que puede coger una asociación.') }}</div>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold fs-7 required">{{ __('Antelación Mínima (Horas)') }}</label>
        <input type="number" name="antelacion_minima_horas" id="{{ $prefix }}antelacion_minima_horas" class="form-control form-control-solid" min="0" value="24" required />
        <div class="text-muted fs-8 mt-1">{{ __('Ej: 24h evita que reserven "para hoy mismo".') }}</div>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold fs-7 required">{{ __('Días Visibles a Futuro') }}</label>
        <input type="number" name="dias_visibles_futuro" id="{{ $prefix }}dias_visibles_futuro" class="form-control form-control-solid" min="1" value="30" required />
        <div class="text-muted fs-8 mt-1">{{ __('Límite del calendario hacia adelante.') }}</div>
    </div>

    <div class="col-12 mt-2">
        <label class="form-check form-switch form-check-custom form-check-solid">
            <input class="form-check-input" type="checkbox" name="is_active" id="{{ $prefix }}is_active" value="1" checked="checked" />
            <span class="form-check-label fw-semibold text-gray-700">
                {{ __('Espacio Activo (Visible para reservas)') }}
            </span>
        </label>
    </div>
</div>