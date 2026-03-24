<div class="modal fade" id="modal_nuevo_bloqueo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            {{-- Importante: El action ya no lleva $espacio, porque ahora puede ser global --}}
            <form action="{{ route('admin.reservas.espacios.bloqueos.store') }}" method="POST" id="form_nuevo_bloqueo">
                @csrf
                {{-- Campos ocultos que se rellenarán con JS antes de enviar --}}
                <input type="hidden" name="start_at" id="hidden_start_at">
                <input type="hidden" name="end_at" id="hidden_end_at">

                <div class="modal-header border-bottom px-7 py-5">
                    <h5 class="modal-title fw-bold text-gray-900">{{ __('Nuevo Cierre / Festivo') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body px-7 py-6">
                    <div class="row g-6">
                        {{-- Espacio afectado --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold fs-7 required">{{ __('¿A qué espacio afecta?') }}</label>
                            <select name="espacio_id" class="form-select form-select-solid">
                                <option value="" class="fw-bold text-danger">{{ __('🛑 A TODOS LOS ESPACIOS DEL AYUNTAMIENTO (Festivo Global)') }}</option>
                                @foreach($espacios as $esp)
                                    <option value="{{ $esp->id }}">{{ $esp->getTranslation('nombre', app()->getLocale()) }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Control de Día Completo (Estilo Google Calendar) --}}
                        <div class="col-12 mb-2">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="is_all_day" checked onchange="toggleTimeInputs('time_inputs_container', this.checked)">
                                <span class="form-check-label fw-bold text-gray-800">
                                    {{ __('Día completo (00:00 a 23:59)') }}
                                </span>
                            </label>
                        </div>

                        {{-- Fechas (Ida y vuelta) --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Desde el día') }}</label>
                            <input type="date" id="ui_start_date" class="form-control form-control-solid" required onchange="syncDates('ui_start_date', 'ui_end_date')" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Hasta el día') }}</label>
                            <input type="date" id="ui_end_date" class="form-control form-control-solid" required />
                            <div class="text-muted fs-8 mt-1">{{ __('Si es un solo día, deja la misma fecha.') }}</div>
                        </div>

                        {{-- Horas (Ocultas si "Día completo" está activo) --}}
                        <div class="col-12 mt-4" id="time_inputs_container" style="display: none;">
                            <div class="row bg-light rounded p-4 border border-gray-200">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7">{{ __('Hora Inicio') }}</label>
                                    <input type="time" id="ui_start_time" class="form-control form-control-solid" value="08:00" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7">{{ __('Hora Fin') }}</label>
                                    <input type="time" id="ui_end_time" class="form-control form-control-solid" value="20:00" />
                                </div>
                            </div>
                        </div>

                        {{-- Motivo --}}
                        <div class="col-12 mt-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Motivo del cierre') }}</label>
                            <ul class="nav nav-tabs nav-line-tabs mb-4 fs-6">
                                @foreach($idiomas as $codigo => $idioma)
                                    <li class="nav-item">
                                        <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#kt_tab_motivo_{{ $codigo }}">{{ $idioma }}</a>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="tab-content">
                                @foreach($idiomas as $codigo => $idioma)
                                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="kt_tab_motivo_{{ $codigo }}" role="tabpanel">
                                        <input type="text" name="motivo[{{ $codigo }}]" class="form-control form-control-solid" placeholder="{{ __('Ej: Obras de mantenimiento, Festivo Local...') }}" {{ $loop->first ? 'required' : '' }} />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-7 py-5 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-6" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-8">{{ __('Guardar Cierre') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>