<div class="modal fade" id="modal_editar_departamento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">

            <form id="form_editar_departamento" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header border-bottom px-5 py-4">
                    <h5 class="modal-title fw-bold text-gray-900">{{ __('Editar Departamento') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body px-5 py-5">
                    <div class="row g-4">

                        <div class="col-12">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Nombre del Departamento') }}</label>
                            <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-3 fs-6 border-transparent">
                                @foreach($idiomas as $codigo => $idioma)
                                    <li class="nav-item">
                                        <a class="nav-link text-active-primary px-3 {{ $loop->first ? 'active' : '' }}"
                                            data-bs-toggle="tab" href="#tab_edit_{{ $codigo }}">
                                            {{ strtoupper($codigo) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="tab-content">
                                @foreach($idiomas as $codigo => $idioma)
                                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab_edit_{{ $codigo }}" role="tabpanel">
                                        <input type="text" name="nombre[{{ $codigo }}]" id="edit_nombre_{{ $codigo }}"
                                            class="form-control form-control-solid"
                                            placeholder="{{ __('Nombre en') }} {{ $idioma }}" required />
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold fs-7">{{ __('Email de contacto') }}</label>
                            <input type="email" class="form-control form-control-solid" name="email" id="edit_depto_email" placeholder="departamento@eguesibd.eus">
                        </div>

                    </div>
                </div>

                <div class="modal-footer border-top px-5 py-4 gap-2">
                    <button type="button" class="btn btn-light rounded-2" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-2 px-6">{{ __('Guardar') }}</button>
                </div>

            </form>
        </div>
    </div>
</div>