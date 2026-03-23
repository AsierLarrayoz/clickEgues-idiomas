<div class="modal fade" tabindex="-1" id="modal_edit_categoria_{{ $cat->id }}">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content timefox-card border-0">
            <div class="modal-header border-0 pb-0 pt-7 px-10">
                <h3 class="modal-title fw-bolder text-dark fs-2">{{ __('Editar Categoría') }}</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div>
            </div>
            <div class="modal-body px-10 pt-5 pb-10">
                <form action="{{ route('admin.configuracion.incidencias.categoria.update', $cat->id) }}" method="POST">
                    @php 
                        $idiomas = ['es' => 'Español', 'eu' => 'Euskera'];
                        //Si queremos añadir otro idioma con añadirlo en el array es suficiente, el formulario se adaptará automáticamente.
                    @endphp
                    @csrf @method('PUT')
                    <div class="fv-row mb-6">
                        <label class="form-label required fw-semibold">{{ __('Nombre de la categoria') }}</label>
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent">
                            @foreach($idiomas as $codigo => $idioma)
                                @php
                                    $traducciones = $cat->getTranslations('nombre');
                                    $falta = empty($traducciones[$codigo]);
                                @endphp
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary px-3 d-flex align-items-center {{ $loop->first ? 'active' : '' }}"
                                        data-bs-toggle="tab" href="#tab_zona_{{ $codigo }}_{{ $cat->id }}">
                                        {{ strtoupper($codigo) }}
                                        @if($falta)
                                            <span class="badge badge-circle badge-danger w-8px h-8px ms-2"
                                                data-bs-toggle="tooltip"
                                                title="{{ __('Falta la traducción al') }} {{ $idioma }}"></span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="tab-content">
                            @foreach($idiomas as $codigo => $idioma)
                                @php
                                    $traducciones  = $cat->getTranslations('nombre');
                                    $valorActual   = $traducciones[$codigo] ?? '';
                                    $refTexto      = '';
                                    if (empty($valorActual)) {
                                        foreach ($traducciones as $lang => $texto) {
                                            if ($lang !== $codigo && !empty($texto)) { $refTexto = $texto; break; }
                                        }
                                    }
                                @endphp
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                    id="tab_zona_{{ $codigo }}_{{ $cat->id }}" role="tabpanel">
                                    <input type="text" name="nombre[{{ $codigo }}]" id="input_nombre_{{ $codigo }}_{{ $cat->id }}"
                                        class="form-control form-control-solid h-45px w-100 px-3 rounded-pill"
                                        placeholder="{{ !empty($refTexto) ? $refTexto : __('Nombre en') . ' ' . $idioma }}"
                                        data-placeholder="{{ __('Nombre en') }} {{ $idioma }}"
                                        value="{{ old('nombre.'.$codigo, $valorActual) }}"
                                        {{ $loop->first ? 'required' : '' }} />
                                    @if(empty($valorActual) && !empty($refTexto))
                                        <div class="text-muted fs-8 mt-2">
                                            <i class="ki-outline ki-information-5 fs-7 text-danger me-1"></i>
                                            {{ __('Se muestra el texto en otro idioma como referencia. Añade la traducción para completar el registro.') }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="row g-5 mb-7 text-start">
                        <div class="col-md-6">
                            <label class="form-label required fw-semibold">{{ __('Departamento') }}</label>
                            <select name="departamento_id" class="form-select form-control-solid rounded-pill bg-light" required>
                                @foreach($departamentos as $depto)
                                    <option value="{{ $depto->id }}" {{ $cat->departamento_id == $depto->id ? 'selected' : '' }}>{{ $depto->nombre ?? $depto->getTranslation('nombre', app()->getLocale()) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required fw-semibold">{{ __('Urgencia') }}</label>
                            <select name="urgency_level_id" class="form-select form-control-solid rounded-pill bg-light" required>
                                @foreach($urgencias as $urgencia)
                                    <option value="{{ $urgencia->id }}" {{ $cat->urgency_level_id == $urgencia->id ? 'selected' : '' }}>{{ $urgencia->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex flex-stack mt-8 pt-5 border-top border-light">
                        <label class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input h-25px w-45px" type="checkbox" name="is_active" value="1" {{ $cat->is_active ? 'checked' : '' }}/>
                            <span class="form-check-label fw-semibold text-gray-600 ms-3">{{ __('Activa') }}</span>
                        </label>
                        <div>
                            <button type="button" class="btn btn-light rounded-pill px-6 me-3" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-8">{{ __('Actualizar') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>