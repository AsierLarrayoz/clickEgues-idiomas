<div class="modal fade" tabindex="-1" id="modal_add_categoria">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content timefox-card border-0">
            <div class="modal-header border-0 pb-0 pt-7 px-10">
                <h3 class="modal-title fw-bolder text-dark fs-2">{{ __('Añadir Nueva Categoría') }}</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div>
            </div>
            <div class="modal-body px-10 pt-5 pb-10">
                <form action="{{ route('admin.configuracion.incidencias.categoria.store') }}" method="POST">
                    @php 
                        $idiomas = ['es' => 'Español', 'eu' => 'Euskera']; 
                        //Si queremos añadir otro idioma con añadirlo en el array es suficiente, el formulario se adaptará automáticamente.
                    @endphp
                    
                    @csrf
                    <div class="fv-row mb-6">
                        <label class="form-label required fw-semibold">{{ __('Nombre de la Zona') }}</label>
                        
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent">
                            @foreach($idiomas as $codigo => $idioma)
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary px-3 {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#tab_zona_{{ $codigo }}">
                                        {{ strtoupper($codigo) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content">
                            @foreach($idiomas as $codigo => $idioma)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab_zona_{{ $codigo }}" role="tabpanel">
                                    <input type="text" name="nombre[{{ $codigo }}]" id="input_nombre_{{ $codigo }}" 
                                        class="form-control form-control-solid h-45px w-100 px-3 rounded-pill" 
                                        placeholder="{{ __('Nombre en') }} {{ $idioma }}" required />
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="row g-5 mb-7">
                        <div class="col-md-6">
                            <label class="form-label required fw-semibold">{{ __('Departamento') }}</label>
                            <select name="departamento_id" class="form-select form-control-solid rounded-pill bg-light" required>
                                <option value="">{{ __('Seleccionar...') }}</option>
                                @foreach($departamentos as $depto)
                                    <option value="{{ $depto->id }}">{{ $depto->getTranslation('nombre', app()->getLocale()) ?? $depto->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required fw-semibold">{{ __('Urgencia') }}</label>
                            <select name="urgency_level_id" class="form-select form-control-solid rounded-pill bg-light" required>
                                <option value="">{{ __('Seleccionar...') }}</option>
                                @foreach($urgencias as $urgencia)
                                    <option value="{{ $urgencia->id }}">{{ $urgencia->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex flex-stack mt-8 pt-5 border-top border-light">
                        <label class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input h-25px w-45px" type="checkbox" name="is_active" value="1" checked/>
                            <span class="form-check-label fw-semibold ms-3">{{ __('Activa') }}</span>
                        </label>
                        <div>
                            <button type="button" class="btn btn-light rounded-pill px-6 me-3" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-8">{{ __('Guardar') }}</button>
                        </div>
                    </div>
                </form>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>