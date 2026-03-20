<div class="modal fade" id="modal_nuevo_trabajador" tabindex="-1" aria-labelledby="equipo_titulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow rounded-4">

            <div class="modal-header border-bottom px-5 py-4">
                <div>
                    <h5 class="modal-title fw-bold text-gray-900 mb-0" id="equipo_titulo"></h5>
                    <p class="text-muted fs-8 mb-0 mt-1">{{ __('Gestiona los miembros de este departamento') }}</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Cerrar') }}"></button>
            </div>

            <div class="modal-body px-5 py-5">

                {{-- Añadir miembro --}}
                <div class="card border rounded-3 bg-light mb-5">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-gray-800 mb-4 d-flex align-items-center gap-2">
                            <i class="ki-outline ki-user-tick fs-5 text-primary"></i> {{ __('Añadir miembro') }}
                        </h6>
                        <form id="form_add_trabajador" method="POST">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-sm-6">
                                    <label class="form-label fw-semibold fs-7 mb-1">{{ __('Usuario') }}</label>
                                    <select name="user_id" class="form-select form-select-sm" data-control="select2" data-dropdown-parent="#modal_nuevo_trabajador" required>
                                        @foreach($usuarios as $u)
                                            <option value="{{ $u->id }}">{{ $u->nombre }} {{ $u->apellido_uno }} · {{ $u->email }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-8 col-sm-4">
                                    <label class="form-label fw-semibold fs-7 mb-1">{{ __('Rol') }}</label>
                                    <select name="is_manager" class="form-select form-select-sm">
                                        <option value="0">{{ __('Trabajador') }}</option>
                                        <option value="1">{{ __('Responsable') }}</option>
                                    </select>
                                </div>
                                <div class="col-4 col-sm-2">
                                    <button type="submit" class="btn btn-primary btn-sm w-100 rounded-2">
                                        <i class="ki-outline ki-plus fs-6"></i> {{ __('Añadir') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Lista miembros --}}
                <h6 class="fw-bold text-gray-800 mb-3 d-flex align-items-center gap-2">
                    <i class="ki-outline ki-people fs-5 text-gray-500"></i> {{ __('Miembros actuales') }}
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <tbody id="lista_equipo_body" class="fs-7"></tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>