<div class="modal fade" id="modal_nuevo_horario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.configuracion.espacios.horarios.store', $espacio) }}" method="POST">
                @csrf
                <div class="modal-header border-bottom px-5 py-4">
                    <h5 class="modal-title fw-bold text-gray-900">{{ __('Añadir Horario de Apertura') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-5 py-5">
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-semibold fs-7 required mb-3">{{ __('Días de la Semana') }}</label>
                            <div class="d-flex flex-wrap gap-4 bg-light p-4 rounded-3 border border-gray-200">
                                @foreach([1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'] as $val => $dia)
                                    <label class="form-check form-check-custom form-check-solid form-check-sm">
                                        <input class="form-check-input" type="checkbox" name="dias_semana[]" value="{{ $val }}" />
                                        <span class="form-check-label text-gray-700 fs-7">{{ __($dia) }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Hora Inicio') }}</label>
                            <input type="time" name="start_time" class="form-control form-control-solid" required />
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Hora Fin') }}</label>
                            <input type="time" name="end_time" class="form-control form-control-solid" required />
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-5 py-4 gap-2">
                    <button type="button" class="btn btn-light rounded-2" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-2 px-6">{{ __('Guardar Horario') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>