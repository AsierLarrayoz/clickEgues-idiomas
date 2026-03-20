<div class="modal fade" tabindex="-1" id="modal_add_urgencia">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content timefox-card border-0">
            <div class="modal-header border-0 pb-0 pt-7 px-10">
                <h3 class="modal-title fw-bolder text-dark fs-2">{{ __('Crear Nivel de Urgencia') }}</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"><i class="ki-outline ki-cross fs-1"></i></div>
            </div>
            <div class="modal-body px-10 pt-5 pb-10">
                <form action="{{ route('admin.configuracion.incidencias.urgencia.store') }}" method="POST">
                    @php 
                        $idiomas = ['es' => 'Español', 'eu' => 'Euskera']; 
                        //Si queremos añadir otro idioma con añadirlo en el array es suficiente, el formulario se adaptará automáticamente.
                    @endphp
                    @csrf
                    <div class="fv-row mb-6">
                        <label class="form-label required fw-semibold">{{ __('Nombre de la urgencia') }}</label>
                        
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent">
                            @foreach($idiomas as $codigo => $idioma)
                                <li class="nav-item">
                                    <a class="nav-link text-active-primary px-3 {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#tab_urgencia_{{ $codigo }}">
                                        {{ strtoupper($codigo) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content">
                            @foreach($idiomas as $codigo => $idioma)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab_urgencia_{{ $codigo }}" role="tabpanel">
                                    <input type="text" name="nombre[{{ $codigo }}]" id="input_nombre_{{ $codigo }}" 
                                        class="form-control form-control-solid h-45px w-100 px-3 rounded-pill" 
                                        placeholder="{{ __('Nombre en') }} {{ $idioma }}" required />
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="row g-5 mb-7">
                        <div class="col-md-7">
                            <label class="form-label  fw-semibold">SLA (Horas)</label>
                            <input type="number" name="sla_horas" class="form-control form-control-solid rounded-pill" min="1"  />
                        </div>
                        <div class="col-md-5">
                            <label class="form-label required fw-semibold">Color</label>
                            <input type="color" name="color_hex" class="form-control form-control-solid h-45px w-100 px-3 rounded-pill cursor-pointer" value="#f25c05" required />
                        </div>
                    </div>
                    <div class="d-flex justify-content-end border-top border-light pt-6">
                        <button type="button" class="btn btn-light rounded-pill px-6 me-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-8">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>