<div class="modal fade" id="modal_editar_texto_{{ $texto->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.configuracion.textos-legales.update', $texto) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="modal-header border-bottom px-7 py-5">
                    <h5 class="modal-title fw-bold">{{ __('Editar:') }} {{ $texto->getTranslation('titulo', app()->getLocale()) }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-7 py-6">
                    {{-- Configuración General --}}
                    <div class="row g-5 mb-7">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold fs-6 required">{{ __('Slug (Identificador URL)') }}</label>
                            <input type="text" name="slug" class="form-control form-control-solid" value="{{ $texto->slug }}" disabled>
                        </div>
                        <div class="col-md-4 d-flex align-items-center mt-9">
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $texto->is_active ? 'checked' : '' }} id="check_active_{{ $texto->id }}"/>
                                <label class="form-check-label fw-bold text-gray-700" for="check_active_{{ $texto->id }}">{{ __('Visible (Activo)') }}</label>
                            </div>
                        </div>
                    </div>

                    {{-- Pestañas de Idioma (Dinámicas) --}}
                    <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-5 fs-6 fw-semibold">
                        @foreach($idiomas as $codigo => $nombre)
                            <li class="nav-item">
                                <a class="nav-link text-primary {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#tab_edit_{{ $codigo }}_{{ $texto->id }}">
                                    {{ $nombre }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Contenido de las Pestañas (Dinámico) --}}
                    <div class="tab-content">
                        @foreach($idiomas as $codigo => $nombre)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab_edit_{{ $codigo }}_{{ $texto->id }}" role="tabpanel">
                                <div class="mb-5">
                                    <label class="form-label fw-semibold required">{{ __('Título') }} ({{ strtoupper($codigo) }})</label>
                                    {{-- Usamos false para que no traiga el fallback si el idioma está vacío --}}
                                    <input type="text" name="titulo[{{ $codigo }}]" class="form-control form-control-solid" value="{{ $texto->getTranslation('titulo', $codigo, false) }}" required>
                                </div>
                                <div>
                                    <label class="form-label fw-semibold required">{{ __('Contenido') }} ({{ strtoupper($codigo) }})</label>
                                    <textarea name="contenido[{{ $codigo }}]" class="form-control form-control-solid" rows="8" required>{{ $texto->getTranslation('contenido', $codigo, false) }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="modal-footer border-top px-7 py-5 justify-content-end">
                    <button type="button" class="btn btn-light rounded-pill px-6" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-8 fw-bold">{{ __('Actualizar Texto') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>