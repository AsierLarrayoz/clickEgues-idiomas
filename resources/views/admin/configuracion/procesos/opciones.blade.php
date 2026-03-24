@extends('layout.app')

@section('content')
{{-- Cabecera Responsiva --}}
<div class="d-flex flex-column flex-sm-row flex-wrap align-items-start align-items-sm-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Gestión de Opciones y Propuestas') }}</h1>
        <div class="text-muted fw-semibold fs-6">{{ $proceso->getTranslation('titulo', app()->getLocale()) }}</div>
    </div>
    
    {{-- Botones de acción 100% ancho en móvil --}}
    <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-sm-auto mt-2 mt-sm-0">
        <a href="{{ route('admin.configuracion.participacion.procesos.index') }}" class="btn btn-light rounded-pill d-flex align-items-center justify-content-center gap-2">
            <i class="ki-outline ki-arrow-left fs-5 m-0"></i> 
            <span class="text-nowrap">{{ __('Volver a Procesos') }}</span>
        </a>
        <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#modal_nueva_opcion">
            <i class="ki-outline ki-plus fs-4 m-0"></i> 
            <span class="text-nowrap">{{ __('Añadir Opción Oficial') }}</span>
        </button>
    </div>
</div>

{{-- Listado de Opciones actuales --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        {{-- Contenedor Drag & Drop --}}
        {{-- Reducimos padding en móvil (p-3) y gap --}}
        <div id="constructor_opciones" class="d-flex flex-column gap-3 gap-md-4 p-3 p-md-5">
            @forelse($opciones as $index => $opcion)
            <div class="card border border-dashed border-gray-300 shadow-sm option-card" data-id="{{ $opcion->id }}">
                
                {{-- Flex-wrap permite que en móvil los botones bajen a una nueva fila --}}
                <div class="card-body p-3 p-md-4 d-flex flex-wrap flex-sm-nowrap align-items-center gap-3 gap-md-4">
                    
                    {{-- Botón de arrastre (Grip) --}}
                    <div class="cursor-grab text-hover-primary flex-shrink-0" title="{{ __('Arrastrar para reordenar') }}">
                        <i class="ki-outline ki-menu fs-1 fs-md-2hx text-muted"></i>
                    </div>

                    {{-- Info de la Opción --}}
                    {{-- style="min-width: 0;" es un truco CSS vital para que el text-truncate funcione dentro de un flexbox --}}
                    <div class="flex-grow-1" style="min-width: 0;">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            {{-- Badge dinámico de Estado --}}
                            @php
                                $colorEstado = match($opcion->estado) {
                                    'oficial' => 'primary',
                                    'finalista' => 'success',
                                    'propuesta_ciudadana' => 'warning',
                                    'borrador' => 'secondary',
                                    'descartada' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-light-{{ $colorEstado }} text-{{ $colorEstado }} fw-bold fs-9 fs-md-8 text-uppercase">
                                {{ str_replace('_', ' ', $opcion->estado) }}
                            </span>
                            
                            {{-- Etiqueta de Autor --}}
                            @if($opcion->esOficial())
                                <span class="badge bg-secondary text-gray-700 fw-bold fs-9 fs-md-8"><i class="ki-outline ki-bank fs-8 fs-md-7 me-1"></i> {{ __('Ayto.') }}</span>
                            @else
                                <span class="badge bg-secondary text-gray-700 fw-bold fs-9 fs-md-8 text-truncate" style="max-width: 120px;">
                                    <i class="ki-outline ki-user fs-8 fs-md-7 me-1"></i> {{ $opcion->autor->nombre ?? __('Ciudadano') }}
                                </span>
                            @endif
                            
                            {{-- Comentarios --}}
                            <span class="text-muted fs-8 fw-semibold ms-auto ms-sm-2 text-nowrap">
                                <i class="ki-outline ki-messages fs-7 me-1"></i> {{ $opcion->comentarios_count }} <span class="d-none d-sm-inline">{{ __('comentarios') }}</span>
                            </span>
                        </div>
                        
                        <h4 class="fw-bold text-gray-800 m-0 fs-6 fs-md-5 mb-1 text-truncate">
                            {{ $opcion->getTranslation('titulo', app()->getLocale()) }}
                        </h4>
                        <div class="text-muted fs-8 fs-md-7 text-truncate">
                            {{ strip_tags($opcion->getTranslation('descripcion', app()->getLocale())) }}
                        </div>
                    </div>

                    {{-- Acciones (En móvil ocupan 100% y se alinean a la derecha con un pequeño borde superior) --}}
                    <div class="d-flex gap-2 flex-shrink-0 w-100 w-sm-auto justify-content-end mt-2 mt-sm-0 pt-2 pt-sm-0 border-top border-sm-0 border-gray-200">
                        {{-- Botón Editar --}}
                        <button type="button" class="btn btn-icon btn-light-warning btn-sm rounded-2 d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#modal_editar_opcion_{{ $opcion->id }}" title="{{ __('Editar') }}" style="min-width: 32px; height: 32px;">
                            <i class="ki-outline ki-pencil fs-5 m-0"></i>
                        </button>
                        
                        {{-- Botón Validar --}}
                        @if($opcion->estado === 'borrador' && $opcion->esCiudadana())
                            <form action="{{ route('admin.configuracion.participacion.procesos.opciones.validar', [$proceso->id, $opcion->id]) }}" method="POST" class="m-0">
                                @csrf @method('PUT')
                                <button type="submit" class="btn btn-icon btn-light-success btn-sm rounded-2 d-inline-flex align-items-center justify-content-center" title="{{ __('Validar y Publicar') }}" style="min-width: 32px; height: 32px;">
                                    <i class="ki-outline ki-check fs-5 m-0"></i>
                                </button>
                            </form>
                        @endif

                        {{-- Botón Eliminar --}}
                        <form action="{{ route('admin.configuracion.participacion.procesos.opciones.destroy', [$proceso->id, $opcion->id]) }}" method="POST" class="m-0" onsubmit="return confirm('{{ __('¿Seguro que quieres borrar esta opción? Se borrarán también sus comentarios.') }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-icon btn-light-danger btn-sm rounded-2 d-inline-flex align-items-center justify-content-center" title="{{ __('Eliminar') }}" style="min-width: 32px; height: 32px;">
                                <i class="ki-outline ki-trash fs-5 m-0"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-10 text-muted">
                <i class="ki-outline ki-abstract-26 fs-3x d-block mb-3 text-gray-400"></i>
                <span class="fs-6 px-4 d-block">{{ __('Aún no hay opciones en este proceso. ¡Añade la primera opción oficial!') }}</span>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Modal Nueva Opción Oficial --}}
<div class="modal fade" id="modal_nueva_opcion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="form_nueva_opcion" action="{{ route('admin.configuracion.participacion.procesos.opciones.store', $proceso) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom px-4 px-md-5 py-4">
                    <h5 class="modal-title fw-bold">{{ __('Añadir Opción Oficial') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-4 px-md-5 py-5">
                    
                    {{-- Título Multiidioma --}}
                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Título de la Opción') }}</label>
                        {{-- Las pestañas de idiomas ahora son deslizables en móvil --}}
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent flex-nowrap text-nowrap" style="overflow-x: auto; overflow-y: hidden;">
                            @foreach($idiomas as $codigo => $idioma)
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary px-3 {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#tab_titulo_{{ $codigo }}">
                                        {{ strtoupper($codigo) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="tab-content">
                            @foreach($idiomas as $codigo => $idioma)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab_titulo_{{ $codigo }}">
                                    <input type="text" name="titulo[{{ $codigo }}]" class="form-control form-control-solid" {{ $loop->first ? 'required' : '' }} placeholder="{{ __('Ej: Renovación del Parque Central') }}" />
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Descripción Multiidioma --}}
                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Descripción Detallada') }}</label>
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent flex-nowrap text-nowrap" style="overflow-x: auto; overflow-y: hidden;">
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
                                    <textarea name="descripcion[{{ $codigo }}]" class="form-control form-control-solid" rows="4" {{ $loop->first ? 'required' : '' }} placeholder="{{ __('Explica en qué consiste la propuesta...') }}"></textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7">{{ __('Vídeo explicativo (Opcional)') }}</label>
                        <input type="url" name="video_url" class="form-control form-control-solid" placeholder="https://youtube.com/...">
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Estado de Publicación') }}</label>
                        <select name="estado" class="form-select form-select-solid" required>
                            <option value="borrador">{{ __('Borrador (No visible)') }}</option>
                            <option value="oficial" selected>{{ __('Oficial (Visible para debate)') }}</option>
                            <option value="finalista">{{ __('Finalista (Pasa a votación)') }}</option>
                        </select>
                    </div>

                    <div class="row g-5">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold fs-7">{{ __('Imagen Principal') }}</label>
                            <input type="file" name="imagen" class="form-control form-control-solid" accept="image/jpeg, image/png, image/webp" />
                            <div class="fs-8 text-muted mt-2">{{ __('Formatos: JPG, PNG, WEBP. Max: 2MB.') }}</div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold fs-7">{{ __('Documento Adjunto (PDF)') }}</label>
                            <input type="file" name="documento" class="form-control form-control-solid" accept="application/pdf" />
                            <div class="fs-8 text-muted mt-2">{{ __('Memoria técnica o planos. Max: 5MB.') }}</div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer px-4 px-md-5 py-4 border-top">
                    <button type="button" class="btn btn-light rounded-2 w-100 w-sm-auto mb-2 mb-sm-0" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" id="btn_guardar_opcion" class="btn btn-primary rounded-2 w-100 w-sm-auto">{{ __('Guardar Opción') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modales Editar Opción --}}
@foreach($opciones as $opcion)
<div class="modal fade" id="modal_editar_opcion_{{ $opcion->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.configuracion.participacion.procesos.opciones.update', [$proceso, $opcion]) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-header border-bottom px-4 px-md-5 py-4">
                    <h5 class="modal-title fw-bold">{{ __('Editar Opción / Cambiar Estado') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-4 px-md-5 py-5 text-start">
                    <div class="mb-6 p-4 bg-light-warning rounded-3 border border-warning border-dashed">
                        <label class="form-label fw-bold text-dark fs-6">{{ __('Estado de la Propuesta') }}</label>
                        <select name="estado" class="form-select form-select-solid fw-bold text-gray-800" required>
                            <option value="borrador" {{ $opcion->estado == 'borrador' ? 'selected' : '' }}>{{ __('Borrador (Oculta)') }}</option>
                            <option value="oficial" {{ $opcion->estado == 'oficial' ? 'selected' : '' }}>{{ __('Oficial (Visible, sin votar)') }}</option>
                            <option value="propuesta_ciudadana" {{ $opcion->estado == 'propuesta_ciudadana' ? 'selected' : '' }}>{{ __('Propuesta Ciudadana (Visible, sin votar)') }}</option>
                            <option value="finalista" {{ $opcion->estado == 'finalista' ? 'selected' : '' }}>{{ __('🌟 Finalista (Activa el botón de Votar)') }}</option>
                            <option value="descartada" {{ $opcion->estado == 'descartada' ? 'selected' : '' }}>{{ __('Descartada (Por inviable)') }}</option>
                        </select>
                        <div class="text-muted fs-8 mt-2">{{ __('Cambia el estado a "Finalista" cuando el proceso pase a la fase de votación.') }}</div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7">{{ __('Título') }}</label>
                        <input type="text" name="titulo[es]" value="{{ $opcion->getTranslation('titulo', 'es') }}" class="form-control form-control-solid" required />
                    </div>

                    <div>
                        <label class="form-label fw-semibold fs-7">{{ __('Descripción') }}</label>
                        <textarea name="descripcion[es]" class="form-control form-control-solid" rows="4" required>{{ $opcion->getTranslation('descripcion', 'es') }}</textarea>
                    </div>
                </div>
                
                <div class="modal-footer px-4 px-md-5 py-4 border-top">
                    <button type="button" class="btn btn-light rounded-2 w-100 w-sm-auto mb-2 mb-sm-0" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-warning rounded-2 w-100 w-sm-auto">{{ __('Guardar Cambios') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection

@section('scripts')
{{-- Tus scripts de SortableJS se quedan exactamente igual, ¡funcionan perfecto! --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('constructor_opciones');
    if (container && container.querySelectorAll('.option-card').length > 0) {
        new Sortable(container, {
            animation: 150,
            handle: '.cursor-grab',
            ghostClass: 'bg-light-primary',
            onEnd: function (evt) {
                let orden = [];
                document.querySelectorAll('.option-card').forEach(function(el, index) {
                    orden.push({ id: el.getAttribute('data-id'), posicion: index + 1 });
                });

                fetch('{{ route("admin.configuracion.participacion.procesos.opciones.reordenar", $proceso) }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ orden: orden })
                });
            }
        });
    }

    const formNuevaOpcion = document.getElementById('form_nueva_opcion');
    const btnGuardar = document.getElementById('btn_guardar_opcion');
    if (formNuevaOpcion && btnGuardar) {
        formNuevaOpcion.addEventListener('submit', function () {
            btnGuardar.disabled = true;
            btnGuardar.innerHTML = '<span class="spinner-border spinner-border-sm align-middle me-2"></span> {{ __("Guardando...") }}';
        });
    }
});
</script>
@endsection