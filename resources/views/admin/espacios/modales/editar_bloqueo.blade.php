<div class="modal fade" id="modal_editar_bloqueo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            {{-- Formulario principal para Editar (PUT) --}}
            <form id="edit_bloqueo_form" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom px-5 py-4 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold text-gray-900">
                        <i class="ki-outline ki-pencil fs-2 me-2 text-danger"></i> {{ __('Editar Bloqueo / Cierre') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-5 py-5">
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Motivo (Ej: Festivo, Obras...)') }}</label>
                            <input type="text" name="motivo" id="edit_bloqueo_motivo" class="form-control form-control-solid" required />
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Fecha Inicio') }}</label>
                            <input type="datetime-local" name="start_at" id="edit_bloqueo_start_at" class="form-control form-control-solid" required />
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Fecha Fin') }}</label>
                            <input type="datetime-local" name="end_at" id="edit_bloqueo_end_at" class="form-control form-control-solid" required />
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-top px-5 py-4 d-flex justify-content-between">
                    {{-- Botón para Borrar (apunta al form oculto) --}}
                    <button type="submit" form="delete_bloqueo_form" class="btn btn-light-danger rounded-2" onclick="return confirm('{{ __('¿Seguro que quieres eliminar este bloqueo?') }}')">
                        <i class="ki-outline ki-trash fs-5"></i> {{ __('Eliminar') }}
                    </button>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light rounded-2" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                        <button type="submit" class="btn btn-danger rounded-2 px-6">{{ __('Guardar Cambios') }}</button>
                    </div>
                </div>
            </form>

            {{-- Formulario oculto para Borrar (DELETE) --}}
            <form id="delete_bloqueo_form" method="POST" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>