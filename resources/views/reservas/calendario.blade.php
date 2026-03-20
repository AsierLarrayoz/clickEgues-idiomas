@extends('layout.app')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" />
    <style>
        #calendar { min-height: 600px; height: calc(100vh - 200px); }
        .fc-event { margin: 1px 2px !important; cursor: pointer; border-radius: 6px; }
        
        /* Efecto al pasar el ratón por los verdes libres */
        .slot-disponible:hover {
            filter: brightness(0.95);
            transform: scale(0.98);
            transition: all 0.2s ease;
        }

        /* Botón flotante que aparece cuando seleccionas */
        .btn-flotante {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            transform: translateY(100px);
            opacity: 0;
        }
        .btn-flotante.show {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
@endsection

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Reservar:') }} {{ $espacio->getTranslation('nombre', app()->getLocale()) }}</h1>
        <div class="text-muted fw-semibold fs-7 d-flex align-items-center flex-wrap gap-4 mt-2">
            <span class="badge badge-light-primary fw-bold"><i class="ki-outline ki-time me-1 text-primary"></i> {{ __('Slots de') }} {{ $espacio->duracion_slot_minutos }} min</span>
            <span class="badge badge-light-danger fw-bold"><i class="ki-outline ki-mouse-square me-1 text-danger"></i> {{ __('Máximo') }} {{ $espacio->max_slots_reserva }} {{ __('slots seguidos') }}</span>
            <span class="badge badge-light-warning fw-bold"><i class="ki-outline ki-calendar-tick me-1 text-warning"></i> {{ __('Antelación mínima:') }} {{ $espacio->antelacion_minima_horas }}h</span>
            <span class="badge badge-light-success fw-bold"><i class="ki-outline ki-calendar-tick me-1 text-success"></i> {{ __('Antelacion máxima:') }} {{ $espacio->dias_visibles_futuro }} {{ __('días') }}</span>
        </div>
    </div>
    <a href="{{ route('reservas.espacios.index') }}" class="btn btn-light rounded-pill d-flex align-items-center gap-2">
        <i class="ki-outline ki-arrow-left fs-4"></i> {{ __('Volver') }}
    </a>
</div>

<div class="alert alert-primary d-flex align-items-center p-5 mb-7 rounded-4">
    <i class="ki-outline ki-pointer fs-2hx text-primary me-4"></i>
    <div class="d-flex flex-column">
        <h4 class="mb-1 text-primary">{{ __('¿Cómo reservar?') }}</h4>
        <span>{{ __('Haz clic en un bloque verde. Si quieres más tiempo, haz clic en el siguiente bloque contiguo.') }}</span>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-6">
        <div id="calendar"></div>
    </div>
</div>

{{-- BOTÓN FLOTANTE --}}
<button id="btn_confirmar_seleccion" class="btn btn-primary btn-lg rounded-pill fw-bold btn-flotante d-flex align-items-center gap-2 px-8 py-4">
    <i class="ki-outline ki-check fs-2"></i> <span id="text_btn_slots">Reservar</span>
</button>

{{-- MODAL DE CONFIRMACIÓN --}}
<div class="modal fade" id="modal_confirmar_reserva" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('reservas.store', $espacio) }}" method="POST">
                @csrf
                <input type="hidden" name="start_at" id="input_start_at">
                <input type="hidden" name="end_at" id="input_end_at">
                <input type="hidden" name="asociacion_id" value="{{ $asociacionId }}">

                <div class="modal-header border-bottom px-7 py-5">
                    <h5 class="modal-title fw-bold text-gray-900">{{ __('Confirmar Reserva') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-7 py-6 text-center">
                    <div class="bg-light-primary rounded p-5 mb-6">
                        <i class="ki-outline ki-calendar-add fs-4x text-primary mb-3 d-block"></i>
                        <h3 class="fw-bold text-gray-900 mb-1" id="ui_fecha">--/--/----</h3>
                        <div class="fs-4 fw-semibold text-primary mb-2">
                            <span id="ui_hora_inicio">--:--</span> {{ __('a') }} <span id="ui_hora_fin">--:--</span>
                        </div>
                        <div class="badge badge-primary fw-bold px-3 py-2" id="ui_total_slots">1 slot</div>
                    </div>
                    
                    <div class="text-start">
                        <label class="form-label fw-semibold fs-7">{{ __('Observaciones (Opcional)') }}</label>
                        <textarea name="observaciones" class="form-control form-control-solid" rows="3" placeholder="{{ __('Ej: Necesitamos la red de voleibol...') }}"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-top px-7 py-5 gap-2 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-6" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-8 fw-bold">{{ __('Confirmar Reserva') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
    let selectedSlots = []; // Array para guardar los slots que el usuario clica
    const maxSlots = {{ $espacio->max_slots_reserva }};
    let calendar;

    function refreshButtonUI() {
        const btn = document.getElementById('btn_confirmar_seleccion');
        if (selectedSlots.length > 0) {
            document.getElementById('text_btn_slots').innerText = `{{ __('Reservar') }} ${selectedSlots.length} slot(s)`;
            btn.classList.add('show');
        } else {
            btn.classList.remove('show');
        }
    }

    // Botón flotante para abrir el modal final
    document.getElementById('btn_confirmar_seleccion').addEventListener('click', function() {
        // Ordenamos los slots seleccionados cronológicamente
        selectedSlots.sort((a, b) => a.startTs - b.startTs);
        
        const firstSlot = selectedSlots[0];
        const lastSlot = selectedSlots[selectedSlots.length - 1];

        // Rellenamos el backend
        document.getElementById('input_start_at').value = firstSlot.startStr.substring(0, 19);
        document.getElementById('input_end_at').value = lastSlot.endStr.substring(0, 19);
        
        // Rellenamos el UI
        document.getElementById('ui_fecha').innerText = new Date(firstSlot.startStr).toLocaleDateString('{{ app()->getLocale() }}');
        document.getElementById('ui_hora_inicio').innerText = new Date(firstSlot.startStr).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        document.getElementById('ui_hora_fin').innerText = new Date(lastSlot.endStr).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        document.getElementById('ui_total_slots').innerText = selectedSlots.length === 1 ? '1 slot' : `${selectedSlots.length} slots`;
        
        new bootstrap.Modal('#modal_confirmar_reserva').show();
    });

    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');
        const slotDurationConfig = '{{ sprintf("%02d:%02d:00", floor($espacio->duracion_slot_minutos / 60), $espacio->duracion_slot_minutos % 60) }}';
        const esMovil = window.innerWidth < 768;
        
        calendar = new FullCalendar.Calendar(calendarEl, {
            locale: '{{ app()->getLocale() }}',
            timeZone: 'local',

            // Definimos la vista de 3 días (Three Day)
            views: {
                timeGridThreeDay: {
                    type: 'timeGrid',
                    duration: { days: 3 },
                    buttonText: '3 días'
                },
                timeGridTwoDay: {
                    type: 'timeGrid',
                    duration: { days: 2},
                    buttonText: '2 días'
                }
            },

            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: esMovil ? 'timeGridTwoDay,timeGridDay' : 'timeGridWeek,timeGridThreeDay,timeGridDay'
            },

            initialView: esMovil ? 'timeGridThreeDay' : 'timeGridWeek',
            slotMinTime: '{{ $minTime }}',
            slotMaxTime: '{{ $maxTime }}',
            allDaySlot: false,
            slotDuration: slotDurationConfig,
            
            events: '{{ route("reservas.disponibilidad", $espacio) }}',
            
            eventDidMount: function(info) {
                const isSelected = selectedSlots.some(s => s.id === info.event.id);
                if (isSelected) {
                    info.el.style.backgroundColor = '#009ef7';
                    info.el.style.borderColor = '#009ef7';
                    const textMain = info.el.querySelector('.fc-event-main');
                    if (textMain) textMain.style.color = '#ffffff';
                }
            },
            
            selectable: false, 

            eventClick: function(info) {
                const props = info.event.extendedProps;
                if (!props.is_available) return;

                const slotId = info.event.id;
                const existingIndex = selectedSlots.findIndex(s => s.id === slotId);

                // ACCIÓN 1: DESELECCIONAR
                if (existingIndex > -1) {
                    selectedSlots.splice(existingIndex, 1);
                    info.event.setProp('color', '#e8fff3'); 
                    info.event.setProp('textColor', '#50cd89');
                    
                    if (selectedSlots.length > 1) {
                        selectedSlots.sort((a,b) => a.startTs - b.startTs);
                        let isContiguous = true;
                        for(let i = 0; i < selectedSlots.length - 1; i++) {
                            if (selectedSlots[i].endTs !== selectedSlots[i+1].startTs) {
                                isContiguous = false;
                                break;
                            }
                        }
                        if (!isContiguous) {
                            selectedSlots.forEach(s => {
                                let ev = calendar.getEventById(s.id);
                                if(ev) { ev.setProp('color', '#e8fff3'); ev.setProp('textColor', '#50cd89'); }
                            });
                            selectedSlots = [];
                            Swal.fire({ icon: 'info', title: 'Selección reiniciada', text: 'Has roto la continuidad de las horas. Vuelve a seleccionar.', timer: 2000, showConfirmButton: false });
                        }
                    }
                } 
                // ACCIÓN 2: SELECCIONAR
                else {
                    if (selectedSlots.length >= maxSlots) {
                        Swal.fire({ icon: 'error', title: 'Límite alcanzado', text: `No puedes reservar más de ${maxSlots} slots.`, confirmButtonText: 'Entendido', customClass: { confirmButton: 'btn btn-primary' } });
                        return;
                    }

                    if (selectedSlots.length > 0) {
                        selectedSlots.sort((a,b) => a.startTs - b.startTs);
                        const earliestStart = selectedSlots[0].startTs;
                        const latestEnd = selectedSlots[selectedSlots.length - 1].endTs;

                        if (props.timestamp_end !== earliestStart && props.timestamp_start !== latestEnd) {
                            Swal.fire({ icon: 'warning', title: 'Selección inválida', text: 'Los horarios deben ser consecutivos (uno detrás de otro).', confirmButtonText: 'Entendido', customClass: { confirmButton: 'btn btn-primary' } });
                            return;
                        }
                    }

                    selectedSlots.push({
                        id: slotId,
                        startTs: props.timestamp_start,
                        endTs: props.timestamp_end,
                        startStr: info.event.startStr,
                        endStr: info.event.endStr
                    });

                    info.event.setProp('color', '#009ef7');
                    info.event.setProp('textColor', '#ffffff');
                }

                refreshButtonUI();
            }
        });
        calendar.render();
    });
</script>
@endsection