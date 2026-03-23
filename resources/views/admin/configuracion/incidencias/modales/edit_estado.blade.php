<div class="modal fade" tabindex="-1" id="modal_edit_estado_{{ $estado->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content timefox-card border-0">
            <div class="modal-header border-0 pb-0 pt-7 px-10">
                <h3 class="modal-title fw-bolder text-dark fs-2">{{ __('Editar Estado') }}</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div>
            </div>
            <div class="modal-body px-10 pt-5 pb-10">
                <form action="{{ route('admin.configuracion.incidencias.estado.update', $estado->id) }}" method="POST">
                    @php 
                        $idiomas = ['es' => 'Español', 'eu' => 'Euskera']; 
                        //Si queremos añadir otro idioma con añadirlo en el array es suficiente, el formulario se adaptará automáticamente.
                    @endphp
                    @csrf @method('PUT')
                    <div class="fv-row mb-6">
                        <label class="form-label required fw-semibold">{{ __('Nombre del estado') }}</label>
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent">
                            @foreach($idiomas as $codigo => $idioma)
                                @php
                                    $traducciones = $estado->getTranslations('nombre');
                                    $falta = empty($traducciones[$codigo]);
                                @endphp
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary px-3 d-flex align-items-center {{ $loop->first ? 'active' : '' }}"
                                        data-bs-toggle="tab" href="#tab_estado_{{ $codigo }}_{{ $estado->id }}">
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
                                    $traducciones  = $estado->getTranslations('nombre');
                                    $valorActual   = $traducciones[$codigo] ?? '';
                                    $refTexto      = '';
                                    if (empty($valorActual)) {
                                        foreach ($traducciones as $lang => $texto) {
                                            if ($lang !== $codigo && !empty($texto)) { $refTexto = $texto; break; }
                                        }
                                    }
                                @endphp
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                    id="tab_estado_{{ $codigo }}_{{ $estado->id }}" role="tabpanel">
                                    <input type="text" name="nombre[{{ $codigo }}]" id="input_nombre_{{ $codigo }}_{{ $estado->id }}"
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
                        <div class="col-md-6"><label class="form-label required fw-semibold">Color</label><input type="color" name="color_hex" class="form-control form-control-solid h-50px px-4 rounded-pill" value="{{ $estado->color_hex }}" required /></div>
                        <div class="col-md-6"><label class="form-label required fw-semibold">Orden Visual</label><input type="number" name="orden_visualizacion" class="form-control form-control-solid rounded-pill" value="{{ $estado->orden_visualizacion }}" required /></div>
                    </div>
                    <div class="border border-dashed border-gray-300 rounded p-5 mb-7 text-start">
                        <div class="form-check form-switch form-check-custom form-check-solid mb-3"><input class="form-check-input" type="checkbox" name="is_initial" value="1" {{ $estado->is_initial ? 'checked' : '' }} /><label class="form-check-label fw-semibold text-gray-700">Estado Inicial</label></div>
                        <div class="form-check form-switch form-check-custom form-check-solid mb-3"><input class="form-check-input" type="checkbox" name="is_final" value="1" {{ $estado->is_final ? 'checked' : '' }} /><label class="form-check-label fw-semibold text-gray-700">Cierra incidencia</label></div>
                        <div class="form-check form-switch form-check-custom form-check-solid"><input class="form-check-input" type="checkbox" name="can_be_reopened" value="1" {{ $estado->can_be_reopened ? 'checked' : '' }} /><label class="form-check-label fw-semibold text-gray-700">Permite reabrir</label></div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-light rounded-pill px-6 me-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-8">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>