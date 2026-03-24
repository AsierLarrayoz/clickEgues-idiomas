<div class="modal fade" id="modal_editar_{{ $reserva->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4 text-start">
                    <form action="{{ route('reservas.update', $reserva) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-header border-bottom px-7 py-5">
                            <h5 class="modal-title fw-bold">{{ __('Editar Observaciones') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body px-7 py-6">
                            <label class="form-label fw-semibold fs-6">{{ __('Notas:') }}</label>
                            <textarea name="observaciones" class="form-control form-control-solid" rows="4">{{ $reserva->observaciones }}</textarea>
                        </div>
                        <div class="modal-footer border-top px-7 py-5 justify-content-end">
                            <button type="button" class="btn btn-light rounded-pill px-6" data-bs-dismiss="modal">{{ __('Cerrar') }}</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-6 fw-bold">{{ __('Guardar Cambios') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>