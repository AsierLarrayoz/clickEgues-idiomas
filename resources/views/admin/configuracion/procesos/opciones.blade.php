@extends('layout.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Gestión de Opciones y Propuestas') }}</h1>
        <div class="text-muted fw-semibold fs-6">{{ $proceso->getTranslation('titulo', app()->getLocale()) }}</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.configuracion.participacion.procesos.index') }}" class="btn btn-light rounded-pill d-flex align-items-center gap-2">
            <i class="ki-outline ki-arrow-left fs-5"></i> {{ __('Volver a Procesos') }}
        </a>
        <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modal_nueva_opcion">
            <i class="ki-outline ki-plus fs-4"></i> {{ __('Añadir Opción Oficial') }}
        </button>
    </div>
</div>

{{-- Listado de Opciones actuales --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        {{-- Contenedor Drag & Drop --}}
        <div id="constructor_opciones" class="d-flex flex-column gap-4 p-5">
            @forelse($opciones as $index => $opcion)
            <div class="card border border-dashed border-gray-300 shadow-sm option-card" data-id="{{ $opcion->id }}">
                <div class="card-body p-5 d-flex align-items-center gap-5">
                    
                    {{-- Botón de arrastre (Grip) --}}
                    <div class="cursor-grab text-hover-primary" title="{{ __('Arrastrar para reordenar') }}">
                        <i class="ki-outline ki-menu fs-1 text-muted"></i>
                    </div>

                    {{-- Info de la Opción --}}
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-3 mb-2">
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
                            <span class="badge bg-light-{{ $colorEstado }} text-{{ $colorEstado }} fw-bold fs-8 text-uppercase">
                                {{ str_replace('_', ' ', $opcion->estado) }}
                            </span>
                            
                            {{-- Etiqueta de Autor --}}
                            @if($opcion->esOficial())
                                <span class="badge bg-secondary text-gray-700 fw-bold fs-8"><i class="ki-outline ki-bank fs-7 me-1"></i> {{ __('Ayuntamiento') }}</span>
                            @else
                                <span class="badge bg-secondary text-gray-700 fw-bold fs-8"><i class="ki-outline ki-user fs-7 me-1"></i> {{ $opcion->autor->nombre ?? __('Ciudadano') }}</span>
                            @endif
                            
                            {{-- Comentarios / Debate --}}
                            <span class="text-muted fs-8 fw-semibold ms-3">
                                <i class="ki-outline ki-messages fs-6 me-1"></i> {{ $opcion->comentarios_count }} {{ __('comentarios') }}
                            </span>
                            </div>
                            
                            <h4 class="fw-bold text-gray-800 m-0 fs-5 mb-1">
                                {{ $opcion->getTranslation('titulo', app()->getLocale()) }}
                            </h4>
                            <div class="text-muted fs-7 text-truncate" style="max-width: 800px;">
                                {{ strip_tags($opcion->getTranslation('descripcion', app()->getLocale())) }}
                            </div>
                        </div>

                        {{-- Acciones --}}
                        <div class="d-flex gap-2 flex-shrink-0">
                            {{-- Botón Editar --}}
                            <button type="button" class="btn btn-icon btn-light-warning btn-sm rounded-2" data-bs-toggle="modal" data-bs-target="#modal_editar_opcion_{{ $opcion->id }}" title="{{ __('Editar') }}">
                                <i class="ki-outline ki-pencil fs-5"></i>
                            </button>
                            
                            {{-- Botón de Validar (Solo si es borrador y la hizo un ciudadano) --}}
                            @if($opcion->estado === 'borrador' && $opcion->esCiudadana())
                                <form action="{{ route('admin.configuracion.participacion.procesos.opciones.validar', [$proceso->id, $opcion->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-icon btn-light-success btn-sm rounded-2" title="{{ __('Validar y Publicar') }}">
                                        <i class="ki-outline ki-check fs-5"></i>
                                    </button>
                                </form>
                            @endif

                            {{-- Botón de Eliminar (El que ya tenías) --}}
                            <form action="{{ route('admin.configuracion.participacion.procesos.opciones.destroy', [$proceso->id, $opcion->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('¿Seguro que quieres borrar esta opción? Se borrarán también sus comentarios.') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-light-danger btn-sm rounded-2" title="{{ __('Eliminar') }}">
                                    <i class="ki-outline ki-trash fs-5"></i>
                                </button>
                            </form>
                        </div>
                        <form action="{{ route('admin.configuracion.participacion.procesos.opciones.destroy', [$proceso->id, $opcion->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('¿Seguro que quieres borrar esta opción? Se borrarán también sus comentarios.') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-icon btn-light-danger btn-sm rounded-2" title="{{ __('Eliminar') }}">
                                <i class="ki-outline ki-trash fs-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-10 text-muted">
                <i class="ki-outline ki-abstract-26 fs-3x d-block mb-3 text-gray-400"></i>
                {{ __('Aún no hay opciones en este proceso. ¡Añade la primera opción oficial!') }}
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
                <div class="modal-header border-bottom px-5 py-4">
                    <h5 class="modal-title fw-bold">{{ __('Añadir Opción Oficial') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-5 py-5">
                    
                    {{-- Título Multiidioma --}}
                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Título de la Opción') }}</label>
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent">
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
                                    <textarea name="descripcion[{{ $codigo }}]" class="form-control form-control-solid" rows="4" {{ $loop->first ? 'required' : '' }} placeholder="{{ __('Explica en qué consiste la propuesta...') }}"></textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7">{{ __('Vídeo explicativo (Opcional)') }}</label>
                        <input type="url" name="video_url" class="form-control form-control-solid" placeholder="https://youtube.com/...">
                    </div>

                    {{-- Estado --}}
                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7 required">{{ __('Estado de Publicación') }}</label>
                        <select name="estado" class="form-select form-select-solid" required>
                            <option value="borrador">{{ __('Borrador (No visible)') }}</option>
                            <option value="oficial" selected>{{ __('Oficial (Visible para debate)') }}</option>
                            <option value="finalista">{{ __('Finalista (Pasa a votación)') }}</option>
                        </select>
                    </div>

                    {{-- Adjuntos --}}
                    <div class="row g-5">
                        <div class="col-6">
                            <label class="form-label fw-semibold fs-7">{{ __('Imagen Principal') }}</label>
                            <input type="file" name="imagen" class="form-control form-control-solid" accept="image/jpeg, image/png, image/webp" />
                            <div class="fs-8 text-muted mt-2">{{ __('Formatos: JPG, PNG, WEBP. Max: 2MB.') }}</div>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold fs-7">{{ __('Documento Adjunto (PDF)') }}</label>
                            <input type="file" name="documento" class="form-control form-control-solid" accept="application/pdf" />
                            <div class="fs-8 text-muted mt-2">{{ __('Memoria técnica o planos. Max: 5MB.') }}</div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer px-5 py-4 border-top">
                    <button type="button" class="btn btn-light rounded-2" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" id="btn_guardar_opcion" class="btn btn-primary rounded-2">{{ __('Guardar Opción') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Modal Editar Opción (Se genera uno por cada tarjeta) --}}
<div class="modal fade" id="modal_editar_opcion_{{ $opcion->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.configuracion.participacion.procesos.opciones.update', [$proceso, $opcion]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom px-5 py-4">
                    <h5 class="modal-title fw-bold">{{ __('Editar Opción / Cambiar Estado') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-5 py-5 text-start">
                    
                    {{-- Cambio de Estado (Lo más importante) --}}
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

                    {{-- Edición de Título --}}
                    <div class="mb-5">
                        <label class="form-label fw-semibold fs-7">{{ __('Título') }}</label>
                        <input type="text" name="titulo[es]" value="{{ $opcion->getTranslation('titulo', 'es') }}" class="form-control form-control-solid" required />
                    </div>

                    {{-- Edición de Descripción --}}
                    <div>
                        <label class="form-label fw-semibold fs-7">{{ __('Descripción') }}</label>
                        <textarea name="descripcion[es]" class="form-control form-control-solid" rows="4" required>{{ $opcion->getTranslation('descripcion', 'es') }}</textarea>
                    </div>

                </div>
                <div class="modal-footer px-5 py-4 border-top">
                    <button type="button" class="btn btn-light rounded-2" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-warning rounded-2">{{ __('Guardar Cambios') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // --- LÓGICA DEL DRAG & DROP ---
    const container = document.getElementById('constructor_opciones');
    
    if (container && container.querySelectorAll('.option-card').length > 0) {
        new Sortable(container, {
            animation: 150,
            handle: '.cursor-grab',
            ghostClass: 'bg-light-primary',
            onEnd: function (evt) {
                let orden = [];
                document.querySelectorAll('.option-card').forEach(function(el, index) {
                    orden.push({
                        id: el.getAttribute('data-id'),
                        posicion: index + 1
                    });
                });

                fetch('{{ route("admin.configuracion.participacion.procesos.opciones.reordenar", $proceso) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ orden: orden })
                }).then(response => {
                    if(response.ok) {
                        console.log('Orden de opciones actualizado correctamente');
                    }
                });
            }
        });
    }

    // --- BLOQUEADOR DE DOBLE ENVÍO ---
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