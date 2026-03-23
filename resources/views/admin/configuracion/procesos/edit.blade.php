@extends('layout.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Editar Proceso de Participación') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.configuracion.participacion.procesos.index') }}" class="text-muted text-hover-primary">{{ __('Procesos') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Editar') }}</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.configuracion.participacion.procesos.index') }}" class="btn btn-light btn-sm rounded-pill d-flex align-items-center gap-2">
        <i class="ki-outline ki-arrow-left fs-5"></i> {{ __('Volver') }}
    </a>
</div>

<form action="{{ route('admin.configuracion.participacion.procesos.update', $proceso->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-5">
        {{-- COLUMNA IZQUIERDA: Info General --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-5">
                <div class="card-header border-bottom px-7 py-5">
                    <h3 class="card-title fw-bold text-gray-800 m-0">{{ __('Información Básica') }}</h3>
                </div>
                <div class="card-body p-7">
                    
                    {{-- Título Multiidioma --}}
                    <div class="mb-7">
                        <label class="form-label fw-semibold fs-6 required">{{ __('Título del Proceso') }}</label>
                        
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent">
                            @foreach($idiomas as $codigo => $idioma)
                                @php
                                    $traduccionesCrudas = (isset($proceso) && $proceso->exists) ? $proceso->getTranslations('titulo') : [];
                                    $faltaTraduccion = empty($traduccionesCrudas[$codigo]);
                                @endphp
                                
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary px-3 {{ $loop->first ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tab" href="#tab_titulo_{{ $codigo }}">
                                        {{ strtoupper($codigo) }}
                                        
                                        @if($faltaTraduccion)
                                            <span class="badge badge-circle badge-danger w-8px h-8px ms-2" data-bs-toggle="tooltip" title="{{ __('Falta traducción') }}"></span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content">
                            @foreach($idiomas as $codigo => $idioma)
                                @php
                                    $traduccionesCrudas = (isset($proceso) && $proceso->exists) ? $proceso->getTranslations('titulo') : [];
                                    $valorActual = $traduccionesCrudas[$codigo] ?? '';
                                    
                                    // MAGIA BIDIRECCIONAL: Buscamos si hay texto en OTRO idioma distinto al actual
                                    $textoReferencia = '';
                                    if (empty($valorActual)) {
                                        foreach($traduccionesCrudas as $lang => $texto) {
                                            if ($lang != $codigo && !empty($texto)) {
                                                $textoReferencia = $texto;
                                                break; // Encontramos uno, paramos de buscar
                                            }
                                        }
                                    }
                                    
                                    // Si todo está vacío (es un proceso nuevo), ponemos un texto genérico
                                    if (empty($textoReferencia)) {
                                        $textoReferencia = __('Título en ') . $idioma;
                                    }
                                @endphp
                                
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab_titulo_{{ $codigo }}">
                                    
                                    <input type="text" name="titulo[{{ $codigo }}]" class="form-control form-control-solid" 
                                        placeholder="{{ $textoReferencia }}" 
                                        {{ $loop->first ? 'required' : '' }} 
                                        value="{{ old('titulo.'.$codigo, $valorActual) }}" />

                                    {{-- Mostramos el aviso solo si este idioma está vacío Y encontramos un texto de referencia en otro --}}
                                    @if(empty($valorActual) && isset($proceso) && $proceso->exists && $textoReferencia !== __('Título en ') . $idioma)
                                        <div class="text-muted fs-8 mt-2">
                                            <i class="ki-outline ki-information-5 fs-7 text-danger me-1"></i> 
                                            {{ __('Se muestra el texto en otro idioma como referencia. Añade la traducción para completar el registro.') }}
                                        </div>
                                    @endif
                                    
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Descripción Multiidioma --}}
                    <div class="mb-7">
                        <label class="form-label fw-semibold fs-6">{{ __('Descripción') }}</label>
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent">
                            @foreach($idiomas as $codigo => $idioma)
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary px-3 {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#tab_desc_{{ $codigo }}">
                                        {{ strtoupper($codigo) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="tab-content">
                            @foreach($idiomas as $codigo => $idioma)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab_desc_{{ $codigo }}">
                                    <textarea name="descripcion[{{ $codigo }}]" class="form-control form-control-solid" rows="4" 
                                        placeholder="{{ __('Descripción en') }} {{ $idioma }}">{{ old('descripcion.'.$codigo, $proceso->getTranslation('descripcion', $codigo)) }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-7">
                        <div class="fv-row mb-8 p-5 bg-light-primary rounded border border-primary border-dashed">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-3 text-primary">
                                <i class="ki-outline ki-lightbulb fs-2 text-primary me-2"></i> {{ __('Participación Activa') }}
                            </label>
                            
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input h-30px w-50px" type="checkbox" name="permite_propuestas_ciudadanas" value="1" id="permite_propuestas" 
                                    {{ (isset($proceso) && $proceso->permite_propuestas_ciudadanas) ? 'checked' : '' }} />
                                <label class="form-check-label fw-semibold text-gray-700 fs-6 cursor-pointer ms-3" for="permite_propuestas">
                                    {{ __('Permitir que los ciudadanos suban sus propias propuestas a este proceso') }}
                                    <div class="text-muted fs-8 fw-normal mt-1">{{ __('Si está desactivado, los ciudadanos solo podrán votar sobre las opciones oficiales del Ayuntamiento.') }}</div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Imagen --}}
                    <div>
                        <label class="form-label fw-semibold fs-6">{{ __('Imagen Destacada') }}</label>
                        <input type="file" name="imagen_destacada" class="form-control form-control-solid" accept="image/*" />
                        <div class="text-muted fs-8 mt-2">{{ __('Formatos recomendados: JPG, PNG, WEBP. Tamaño máximo: 2MB.') }}</div>
                    </div>

                </div>
            </div>
        </div>

        {{-- COLUMNA DERECHA: Fases y Fechas --}}
        <div class="col-12 col-lg-4">
            
            {{-- Fase Manual --}}
            <div class="card border-0 shadow-sm rounded-4 mb-5">
                <div class="card-header border-bottom px-7 py-5">
                    <h3 class="card-title fw-bold text-gray-800 m-0">{{ __('Fase Actual') }}</h3>
                </div>
                <div class="card-body p-7">
                    <label class="form-label fw-semibold fs-7 required">{{ __('Control Manual de Fase') }}</label>
                    <select name="fase_actual_id" class="form-select form-select-solid" required>
                        <option value="">{{ __('Seleccionar...') }}</option>
                        @foreach($fases as $fase)
                            <option value="{{ $fase->id }}" 
                                {{ old('fase_actual_id', $proceso->fase_actual_id) == $fase->id ? 'selected' : '' }}>
                                {{ $fase->getTranslation('nombre', app()->getLocale()) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="text-muted fs-8 mt-2">{{ __('Cambia la fase del proceso manualmente.') }}</div>
                </div>
            </div>

            {{-- Automatización de Fechas --}}
            <div class="card border-0 shadow-sm rounded-4 mb-5">
                <div class="card-header border-bottom px-7 py-5">
                    <h3 class="card-title fw-bold text-gray-800 m-0">{{ __('Automatización (Opcional)') }}</h3>
                </div>
                <div class="card-body p-7">
                    <div class="alert alert-primary bg-primary bg-opacity-10 border-0 p-4 mb-5 rounded-4 fs-8 text-primary">
                        <i class="ki-outline ki-information fs-5 me-1 text-primary"></i>
                        {{ __('Si rellenas estas fechas, el sistema cambiará de fase automáticamente al llegar el día y la hora indicados.') }}
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold fs-7">{{ __('Apertura Pública (Informativa)') }}</label>
                        <input type="datetime-local" name="fecha_fase_publica" class="form-control form-control-solid" 
                            value="{{ old('fecha_fase_publica', $proceso->fecha_fase_publica ? $proceso->fecha_fase_publica->format('Y-m-d\TH:i') : '') }}" />
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold fs-7">{{ __('Apertura Debate (Registrados)') }}</label>
                        <input type="datetime-local" name="fecha_fase_registrados" class="form-control form-control-solid" 
                            value="{{ old('fecha_fase_registrados', $proceso->fecha_fase_registrados ? $proceso->fecha_fase_registrados->format('Y-m-d\TH:i') : '') }}" />
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold fs-7">{{ __('Apertura de Votaciones') }}</label>
                        <input type="datetime-local" name="fecha_fase_votacion" class="form-control form-control-solid" 
                            value="{{ old('fecha_fase_votacion', $proceso->fecha_fase_votacion ? $proceso->fecha_fase_votacion->format('Y-m-d\TH:i') : '') }}" />
                    </div>

                    <div>
                        <label class="form-label fw-semibold fs-7">{{ __('Cierre del Proceso') }}</label>
                        <input type="datetime-local" name="fecha_cierre" class="form-control form-control-solid" 
                            value="{{ old('fecha_cierre', $proceso->fecha_cierre ? $proceso->fecha_cierre->format('Y-m-d\TH:i') : '') }}" />
                    </div>
                </div>
            </div>

            {{-- Botones de acción --}}
            <div class="d-flex justify-content-end gap-3">
                <a href="{{ route('admin.configuracion.participacion.procesos.index') }}" class="btn btn-light rounded-2">{{ __('Cancelar') }}</a>
                <button type="submit" class="btn btn-primary rounded-2 px-8">{{ __('Actualizar Proceso') }}</button>
            </div>

        </div>
    </div>
</form>
@endsection