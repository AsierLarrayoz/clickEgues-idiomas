{{-- Modal para Confirmar Reserva --}}
<div class="modal fade" id="modal_reservar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('reservas.store') }}" method="POST" id="form_reserva">
                @csrf
                {{-- ID oculto del slot que seleccionó en el calendario --}}
                <input type="hidden" name="slots_espacio_id" id="input_slot_id">
                
                <div class="modal-header border-bottom px-7 py-5 bg-light-primary">
                    <h5 class="modal-title fw-bold text-primary">
                        <i class="ki-outline ki-calendar-tick fs-2 me-2 text-primary"></i> {{ __('Confirmar Reserva') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-7 py-6">
                    {{-- Resumen visual del horario elegido --}}
                    <div class="bg-light rounded-4 p-5 mb-6 text-center border border-dashed border-gray-300">
                        <h4 class="fw-bolder text-dark mb-1" id="resumen_fecha"></h4>
                        <div class="text-primary fw-bold fs-5" id="resumen_hora"></div>
                        <div class="text-muted fs-7 mt-2" id="resumen_plazas"></div>
                    </div>

                    <div class="row g-5">
                        {{-- Plazas a reservar --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Número de plazas') }}</label>
                            <select name="plazas" id="input_plazas" class="form-select form-select-solid" required>
                                <option value="1">1 {{ __('plaza') }}</option>
                                <option value="2">2 {{ __('plazas') }}</option>
                                <option value="3">3 {{ __('plazas') }}</option>
                            </select>
                        </div>

                        {{-- Reserva en nombre de asociación (Solo si el usuario pertenece a alguna) --}}
                        @if(auth()->user()->asociaciones->count() > 0)
                            <div class="col-12">
                                <label class="form-label fw-semibold fs-7">{{ __('Reservar en nombre de') }}</label>
                                <select name="reserved_as_association_id" class="form-select form-select-solid">
                                    <option value="">{{ __('Reserva individual (A mi nombre)') }}</option>
                                    @foreach(auth()->user()->asociaciones as $asoc)
                                        <option value="{{ $asoc->id }}">{{ $asoc->nombre }}</option>
                                    @endforeach
                                </select>
                                <div class="text-muted fs-8 mt-1">{{ __('Si es para un evento de tu asociación, selecciónala aquí.') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="modal-footer border-top px-7 py-5">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-8" id="btn_submit_reserva">
                        {{ __('Confirmar Reserva') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>