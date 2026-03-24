<div class="modal fade" id="modal_editar_horario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="edit_horario_form" method="POST">
                @csrf @method('PUT')
                <div class="modal-header border-bottom px-5 py-4">
                    <h5 class="modal-title fw-bold text-gray-900">{{ __('Editar Horario') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-5 py-5">
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Día de la Semana') }}</label>
                            <select name="dia_semana" id="edit_dia_semana" class="form-select form-select-solid" required>
                                <option value="1">{{ __('Lunes') }}</option><option value="2">{{ __('Martes') }}</option>
                                <option value="3">{{ __('Miércoles') }}</option><option value="4">{{ __('Jueves') }}</option>
                                <option value="5">{{ __('Viernes') }}</option><option value="6">{{ __('Sábado') }}</option>
                                <option value="7">{{ __('Domingo') }}</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Hora Inicio') }}</label>
                            <input type="time" name="start_time" id="edit_start_time" class="form-control form-control-solid" required />
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Hora Fin') }}</label>
                            <input type="time" name="end_time" id="edit_end_time" class="form-control form-control-solid" required />
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-5 py-4 d-flex justify-content-between">
                    <button type="submit" form="delete_horario_form" class="btn btn-light-danger rounded-2" onclick="return confirm('{{ __('¿Borrar este horario?') }}')">
                        <i class="ki-outline ki-trash fs-5"></i> {{ __('Eliminar') }}
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light rounded-2" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                        <button type="submit" class="btn btn-primary rounded-2 px-6">{{ __('Guardar') }}</button>
                    </div>
                </div>
            </form>
            <form id="delete_horario_form" method="POST" class="d-none">@csrf @method('DELETE')</form>
        </div>
    </div>
</div>