<div class="modal fade" id="modal_editar_bloqueo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="form_editar_bloqueo" method="POST">
                @csrf @method('PUT')
                <input type="hidden" name="start_at" id="edit_hidden_start_at">
                <input type="hidden" name="end_at" id="edit_hidden_end_at">

                <div class="modal-header border-bottom px-7 py-5">
                    <h5 class="modal-title fw-bold text-gray-900">{{ __('Editar Cierre') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-7 py-6">
                    <div class="alert alert-primary d-flex align-items-center p-4 mb-6">
                        <i class="ki-outline ki-information fs-2hx text-primary me-4"></i>
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-primary">{{ __('Nota informativa') }}</h4>
                            <span>{{ __('Los cambios liberarán o bloquearán horas en el calendario al instante.') }}</span>
                        </div>
                    </div>

                    <div class="row g-6">
                        {{-- Control de Día Completo --}}
                        <div class="col-12 mb-2">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="edit_is_all_day" onchange="toggleTimeInputs('edit_time_inputs_container', this.checked)">
                                <span class="form-check-label fw-bold text-gray-800">
                                    {{ __('Día completo (00:00 a 23:59)') }}
                                </span>
                            </label>
                        </div>

                        {{-- Fechas --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Desde el día') }}</label>
                            <input type="date" id="edit_ui_start_date" class="form-control form-control-solid" required onchange="syncDates('edit_ui_start_date', 'edit_ui_end_date')" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Hasta el día') }}</label>
                            <input type="date" id="edit_ui_end_date" class="form-control form-control-solid" required />
                        </div>

                        {{-- Horas --}}
                        <div class="col-12 mt-4" id="edit_time_inputs_container">
                            <div class="row bg-light rounded p-4 border border-gray-200">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7">{{ __('Hora Inicio') }}</label>
                                    <input type="time" id="edit_ui_start_time" class="form-control form-control-solid" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-7">{{ __('Hora Fin') }}</label>
                                    <input type="time" id="edit_ui_end_time" class="form-control form-control-solid" />
                                </div>
                            </div>
                        </div>

                        {{-- Motivo --}}
                        <div class="col-12 mt-6">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Motivo del cierre') }}</label>
                            
                            <ul class="nav nav-tabs nav-line-tabs mb-4 fs-6">
                                @foreach($idiomas as $codigo => $idioma)
                                    @php
                                        $traduccionesCrudas = (isset($cierre) && $cierre->exists) ? $cierre->getTranslations('motivo') : [];
                                        $faltaTraduccion = empty($traduccionesCrudas[$codigo]);
                                    @endphp
                                    
                                    <li class="nav-item">
                                        <a class="nav-link {{ $loop->first ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tab" href="#kt_tab_edit_motivo_{{ $codigo }}">
                                            {{ $idioma }}
                                            @if($faltaTraduccion)
                                                <span class="badge badge-circle badge-danger w-8px h-8px ms-2" 
                                                    data-bs-toggle="tooltip" 
                                                    title="{{ __('Falta la traducción al') }} {{ $idioma }}"></span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="tab-content">
                                @foreach($idiomas as $codigo => $idioma)
                                    @php
                                        $traduccionesCrudas = (isset($cierre) && $cierre->exists) ? $cierre->getTranslations('motivo') : [];
                                        $valorActual = $traduccionesCrudas[$codigo] ?? '';

                                        $textoReferencia = '';
                                        if (empty($valorActual)) {
                                            foreach($traduccionesCrudas as $lang => $texto) {
                                                if ($lang != $codigo && !empty($texto)) {
                                                    $textoReferencia = $texto;
                                                    break;
                                                }
                                            }
                                        }

                                        if (empty($textoReferencia)) {
                                            $textoReferencia = __('Motivo en ') . $idioma;
                                        }
                                    @endphp
                                    
                                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="kt_tab_edit_motivo_{{ $codigo }}" role="tabpanel">
                                        <input type="text" 
                                            name="motivo[{{ $codigo }}]" 
                                            id="edit_motivo_{{ $codigo }}" 
                                            class="form-control form-control-solid" 
                                            placeholder="{{ $textoReferencia }}"
                                            {{ $loop->first ? 'required' : '' }}
                                            value="{{ old('motivo.'.$codigo, $valorActual) }}" />

                                        @if(empty($valorActual) && isset($cierre) && $cierre->exists && $textoReferencia !== __('Motivo en ') . $idioma)
                                            <div class="text-muted fs-8 mt-2">
                                                <i class="ki-outline ki-information-5 fs-7 text-danger me-1"></i>
                                                {{ __('Se muestra el texto en otro idioma como referencia. Añade la traducción para completar el registro.') }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-7 py-5 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-6" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-8">{{ __('Guardar Cambios') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>