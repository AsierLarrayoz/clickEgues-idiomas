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
        
        /* Efectos para la foto */
        .hover-opacity-100:hover { opacity: 1 !important; }
        .transition-300 { transition: all 0.3s ease; }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f4; 
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #dbdfe9; 
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #b5b5c3; 
        }
    </style>
@endsection

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Reservar Espacio') }}</h1>
        <div class="text-muted fw-semibold fs-7 mt-1">
            {{ __('Selecciona las horas libres en el calendario para crear tu reserva.') }}
        </div>
    </div>
    <a href="{{ route('reservas.espacios.index') }}" class="btn btn-light rounded-pill d-flex align-items-center gap-2">
        <i class="ki-outline ki-arrow-left fs-4"></i> {{ __('Volver') }}
    </a>
</div>

<div class="row g-6">
    {{-- COLUMNA IZQUIERDA: TARJETA DEL ESPACIO --}}
    <div class="col-lg-4 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-sticky" style="top: 20px;">
            
            {{-- Foto del espacio (Clica para ampliar) --}}
            <div class="d-block w-100 position-relative" style="height: 200px; cursor: pointer;" onclick="abrirVisor('{{ $espacio->foto_url }}', '{{ addslashes($espacio->getTranslation('nombre', app()->getLocale())) }}')">
                <div class="position-absolute top-0 w-100 h-100" style="background-image: url('{{ $espacio->foto_url }}'); background-position: center; background-size: cover; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"></div>
                <div class="position-absolute top-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition-300">
                    <i class="ki-outline ki-magnifier fs-2x text-white"></i>
                </div>
            </div>

            <div class="card-header border-0 pt-6">
                <div class="card-title m-0 d-flex flex-column">
                    <h3 class="fw-bold text-gray-900 fs-3">{{ $espacio->getTranslation('nombre', app()->getLocale()) }}</h3>
                </div>
            </div>
            
            <div class="card-body pb-6">
                <p class="text-gray-600 fw-semibold fs-6 mb-6">
                    {{ $espacio->getTranslation('descripcion', app()->getLocale()) ?? __('Sin descripción disponible.') }}
                </p>

                {{-- Reglas en formato lista vertical para ahorrar espacio --}}
                <div class="d-flex flex-column gap-3">
                    <div class="border border-gray-300 border-dashed rounded py-2 px-3 d-flex align-items-center">
                        <i class="ki-outline ki-time fs-3 text-gray-500 me-3"></i>
                        <div class="d-flex flex-column">
                            <span class="text-muted fw-bold fs-8">{{ __('Duración del bloque') }}</span>
                            <span class="text-gray-900 fw-bold fs-7">{{ $espacio->duracion_slot_minutos }} min</span>
                        </div>
                    </div>
                    <div class="border border-gray-300 border-dashed rounded py-2 px-3 d-flex align-items-center">
                        <i class="ki-outline ki-mouse-square fs-3 text-gray-500 me-3"></i>
                        <div class="d-flex flex-column">
                            <span class="text-muted fw-bold fs-8">{{ __('Límite de reserva') }}</span>
                            <span class="text-gray-900 fw-bold fs-7">{{ $espacio->max_slots_reserva }} {{ __('bloques seguidos') }}</span>
                        </div>
                    </div>
                    <div class="border border-gray-300 border-dashed rounded py-2 px-3 d-flex align-items-center">
                        <i class="ki-outline ki-timer fs-3 text-gray-500 me-3"></i>
                        <div class="d-flex flex-column">
                            <span class="text-muted fw-bold fs-8">{{ __('Antelación mínima') }}</span>
                            <span class="text-gray-900 fw-bold fs-7">{{ $espacio->antelacion_minima_horas }}h</span>
                        </div>
                    </div>
                    <div class="border border-gray-300 border-dashed rounded py-2 px-3 d-flex align-items-center">
                        <i class="ki-outline ki-calendar-tick fs-3 text-gray-500 me-3"></i>
                        <div class="d-flex flex-column">
                            <span class="text-muted fw-bold fs-8">{{ __('Visibilidad futura') }}</span>
                            <span class="text-gray-900 fw-bold fs-7">{{ $espacio->dias_visibles_futuro }} {{ __('días') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- COLUMNA DERECHA: EL CALENDARIO --}}
    <div class="col-lg-8 col-xl-9">
        <div class="alert alert-primary d-flex align-items-center p-5 mb-6 rounded-4">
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
    </div>
</div>

{{-- BOTÓN FLOTANTE --}}
<button id="btn_confirmar_seleccion" class="btn btn-primary btn-lg rounded-pill fw-bold btn-flotante d-flex align-items-center gap-2 px-8 py-4">
    <i class="ki-outline ki-check fs-2"></i> <span id="text_btn_slots">Reservar</span>
</button>


{{-- MODAL DE CONFIRMACIÓN (Inteligente: Crear o Editar) --}}
<div class="modal fade" id="modal_confirmar_reserva" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            {{-- La ruta cambia automáticamente si existe $reservaAEditar --}}
            <form action="{{ isset($reservaAEditar) ? route('reservas.update', $reservaAEditar->id) : route('reservas.store', $espacio) }}" method="POST">
                @csrf
                @if(isset($reservaAEditar))
                    @method('PUT')
                @endif
                
                <input type="hidden" name="start_at" id="input_start_at">
                <input type="hidden" name="end_at" id="input_end_at">
                <input type="hidden" name="asociacion_id" value="{{ $asociacionId }}">

                <div class="modal-header border-bottom px-7 py-5">
                    <h5 class="modal-title fw-bold text-gray-900">
                        {{ isset($reservaAEditar) ? __('Actualizar Reserva') : __('Confirmar Reserva') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body px-7 py-6 text-center">
                    {{-- Tarjeta superior con fechas y horas --}}
                    <div class="bg-light-primary rounded p-5 mb-6">
                        <i class="ki-outline ki-calendar-add fs-4x text-primary mb-3 d-block"></i>
                        <h3 class="fw-bold text-gray-900 mb-1" id="ui_fecha">--/--/----</h3>
                        <div class="fs-4 fw-semibold text-primary mb-2">
                            <span id="ui_hora_inicio">--:--</span> {{ __('a') }} <span id="ui_hora_fin">--:--</span>
                        </div>
                        <div class="badge badge-primary fw-bold px-3 py-2" id="ui_total_slots">1 slot</div>
                    </div>
                    
                    {{-- Textarea de Observaciones --}}
                    <div class="text-start mb-6">
                        <label class="form-label fw-semibold fs-7">{{ __('Observaciones (Opcional)') }}</label>
                        <textarea name="observaciones" class="form-control form-control-solid" rows="3" placeholder="{{ __('Ej: Necesitamos la red de voleibol...') }}">{{ $reservaAEditar->observaciones ?? '' }}</textarea>
                    </div>

                    {{-- ======================================================= --}}
                    {{-- CAJA DE NORMATIVA DE LECTURA OBLIGATORIA (SCROLL) --}}
                    {{-- ======================================================= --}}
                    @if(isset($instrucciones) && $instrucciones->is_active)
                    <div class="text-start mt-8 pt-6 border-top border-gray-200">
                        <label class="form-label fw-bold text-gray-900 fs-6 mb-3">
                            <i class="ki-outline ki-document text-primary fs-4 me-1"></i>
                            {{ $instrucciones->getTranslation('titulo', app()->getLocale()) }}
                        </label>
                        
                        {{-- Caja con scroll (h-200px fuerza la altura) --}}
                        <div class="bg-light rounded border border-gray-300 p-5 overflow-auto mb-4 custom-scrollbar" id="caja_normativa" style="height: 180px;">
                            <div class="prose max-w-none fs-7 text-gray-700">
                                {!! $instrucciones->getTranslation('contenido', app()->getLocale()) !!}
                            </div>
                        </div>

                        {{-- Checkbox de Aceptación (Empieza bloqueado) --}}
                        <div class="form-check form-check-custom form-check-solid form-check-success mb-2" id="contenedor_check">
                            <input class="form-check-input" type="checkbox" name="acepta_normativa" id="check_normativa" required disabled>
                            <label class="form-check-label fs-7 fw-semibold text-gray-800 cursor-pointer" for="check_normativa">
                                {{ __('He leído y acepto la normativa de uso.') }}
                            </label>
                        </div>
                        
                        {{-- Mensaje de Ayuda (Rojo al inicio) --}}
                        <div class="text-muted fs-8" id="texto_ayuda_normativa">
                            <i class="ki-outline ki-arrow-down fs-7 me-1 text-danger"></i>
                            <span class="text-danger">{{ __('Debes leer el documento (hacer scroll hasta el final) para poder aceptar.') }}</span>
                        </div>
                    </div>
                    @endif
                    {{-- ======================================================= --}}

                </div>
                
                <div class="modal-footer border-top px-7 py-5 gap-2 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-6" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    {{-- Si el usuario no marca la casilla, este botón no hará nada gracias al "required" del check --}}
                    <button type="submit" class="btn btn-primary rounded-pill px-8 fw-bold">
                        {{ isset($reservaAEditar) ? __('Guardar Cambios') : __('Confirmar Reserva') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL VISOR DE IMAGEN --}}
<div class="modal fade" id="modal_visor_imagen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-header border-0 justify-content-end p-0 mb-3">
                <button type="button" class="btn btn-icon btn-color-white bg-dark bg-opacity-25 hover-bg-opacity-50 w-40px h-40px rounded-circle" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ki-outline ki-cross fs-2"></i>
                </button>
            </div>
            <div class="modal-body p-0 text-center">
                <img id="visor_img_src" src="" class="img-fluid rounded-4 shadow-lg" style="max-height: 80vh;" alt="Vista ampliada">
                <h3 id="visor_img_titulo" class="text-white mt-4 fw-bold" style="text-shadow: 0 2px 4px rgba(0,0,0,0.5);"></h3>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
    function abrirVisor(urlImagen, titulo) {
        document.getElementById('visor_img_src').src = urlImagen;
        document.getElementById('visor_img_titulo').innerText = titulo;
        new bootstrap.Modal(document.getElementById('modal_visor_imagen')).show();
    }

    let selectedSlots = []; 
    let removedOriginalSlots = []; 
    const maxSlots = {{ $espacio->max_slots_reserva }};
    let calendar;

    function refreshButtonUI() {
        const btn = document.getElementById('btn_confirmar_seleccion');
        
        const isModalOpen = document.body.classList.contains('modal-open');

        if (selectedSlots.length > 0 && !isModalOpen) {
            const verbo = {{ isset($reservaAEditar) ? 'true' : 'false' }} ? '{{ __("Modificar a") }}' : '{{ __("Reservar") }}';
            document.getElementById('text_btn_slots').innerText = `${verbo} ${selectedSlots.length} slot(s)`;
            btn.classList.add('show');
        } else {
            btn.classList.remove('show');
        }
    }

    
    document.addEventListener('show.bs.modal', function () {
        const btn = document.getElementById('btn_confirmar_seleccion');
        if(btn) btn.classList.remove('show');
    });

    document.addEventListener('hidden.bs.modal', function () {
        refreshButtonUI(); 
    });

    document.getElementById('btn_confirmar_seleccion').addEventListener('click', function() {
        selectedSlots.sort((a, b) => a.startTs - b.startTs);
        const firstSlot = selectedSlots[0];
        const lastSlot = selectedSlots[selectedSlots.length - 1];

        document.getElementById('input_start_at').value = firstSlot.startStr.substring(0, 19);
        document.getElementById('input_end_at').value = lastSlot.endStr.substring(0, 19);
        
        document.getElementById('ui_fecha').innerText = new Date(firstSlot.startStr).toLocaleDateString('{{ app()->getLocale() }}');
        document.getElementById('ui_hora_inicio').innerText = new Date(firstSlot.startStr).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        document.getElementById('ui_hora_fin').innerText = new Date(lastSlot.endStr).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        document.getElementById('ui_total_slots').innerText = selectedSlots.length === 1 ? '1 slot' : `${selectedSlots.length} slots`;
        
        new bootstrap.Modal('#modal_confirmar_reserva').show();
    });

    // Helper function to visually set a slot to SELECTED (Blue with X)
    function setSlotVisualSelected(event) {
        event.setProp('color', '#009ef7');
        event.setProp('textColor', '#ffffff');
        event.setProp('title', '❌'); // Using a simple text X instead of HTML to avoid rendering conflicts
    }

    // Helper function to visually set a slot to FREE (Green, no text)
    function setSlotVisualFree(event) {
        event.setProp('color', '#e8fff3');
        event.setProp('textColor', '#50cd89');
        event.setProp('title', ''); // Clear the title
    }

    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');
        const slotDurationConfig = '{{ sprintf("%02d:%02d:00", floor($espacio->duracion_slot_minutos / 60), $espacio->duracion_slot_minutos % 60) }}';
        const esMovil = window.innerWidth < 768;
        
        calendar = new FullCalendar.Calendar(calendarEl, {
            locale: '{{ app()->getLocale() }}',
            timeZone: 'local',
            initialDate: '{{ $initialDate }}', 
            views: {
                timeGridThreeDay: { type: 'timeGrid', duration: { days: 3 }, buttonText: '3 días' },
                timeGridTwoDay: { type: 'timeGrid', duration: { days: 2 }, buttonText: '2 días' }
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
            events: '{{ route("reservas.disponibilidad", $espacio) }}?edit_reserva_id={{ $reservaAEditar->id ?? "" }}',
            
            eventDidMount: function(info) {
                const props = info.event.extendedProps;
                
                // ONLY INITIAL LOAD LOGIC HERE
                if (props.is_my_edition && !removedOriginalSlots.includes(info.event.id)) {
                    if (!selectedSlots.some(s => s.id === info.event.id)) {
                        selectedSlots.push({
                            id: info.event.id, startTs: props.timestamp_start, endTs: props.timestamp_end, 
                            startStr: info.event.startStr, endStr: info.event.endStr
                        });
                        // Use setTimeout to ensure FullCalendar has finished its initial render cycle before mutating props
                        setTimeout(() => {
                            setSlotVisualSelected(info.event);
                        }, 0);
                    }
                }
            },
            
            eventsSet: function() {
                refreshButtonUI();
            },

            selectable: false, 
            eventClick: function(info) {
                const props = info.event.extendedProps;
                if (!props.is_available) return;

                const slotId = info.event.id;
                const existingIndex = selectedSlots.findIndex(s => s.id === slotId);

                if (existingIndex > -1) {
                    // DESELECCIONAR
                    selectedSlots.splice(existingIndex, 1);
                    removedOriginalSlots.push(slotId); 
                    
                    setSlotVisualFree(info.event);
                    
                    // Continuity check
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
                                removedOriginalSlots.push(s.id);
                                let ev = calendar.getEventById(s.id);
                                if(ev) setSlotVisualFree(ev);
                            });
                            selectedSlots = [];
                            Swal.fire({ icon: 'info', title: 'Selección reiniciada', text: 'Al quitar esa hora has partido la reserva en dos. Selecciona de nuevo.', timer: 3000, showConfirmButton: false });
                        }
                    }
                } else {
                    // SELECCIONAR
                    if (selectedSlots.length >= maxSlots) {
                        Swal.fire({ icon: 'error', title: 'Límite alcanzado', text: `No puedes reservar más de ${maxSlots} slots.`, confirmButtonText: 'Entendido', customClass: { confirmButton: 'btn btn-primary' } });
                        return;
                    }

                    if (selectedSlots.length > 0) {
                        selectedSlots.sort((a,b) => a.startTs - b.startTs);
                        const earliestStart = selectedSlots[0].startTs;
                        const latestEnd = selectedSlots[selectedSlots.length - 1].endTs;

                        if (props.timestamp_end !== earliestStart && props.timestamp_start !== latestEnd) {
                            Swal.fire({ icon: 'warning', title: 'Horas no consecutivas', text: 'Solo puedes añadir horas que estén pegadas a tu reserva.', confirmButtonText: 'Entendido', customClass: { confirmButton: 'btn btn-primary' } });
                            return;
                        }
                    }

                    removedOriginalSlots = removedOriginalSlots.filter(id => id !== slotId);

                    selectedSlots.push({
                        id: slotId, startTs: props.timestamp_start, endTs: props.timestamp_end, startStr: info.event.startStr, endStr: info.event.endStr
                    });

                    setSlotVisualSelected(info.event);
                }
                refreshButtonUI();
            }
        });
        calendar.render();
    });
    document.addEventListener('DOMContentLoaded', function () {
        const modalReserva = document.getElementById('modal_confirmar_reserva'); // Capturamos el modal
        const cajaNormativa = document.getElementById('caja_normativa');
        const checkNormativa = document.getElementById('check_normativa');
        const textoAyuda = document.getElementById('texto_ayuda_normativa');
        const contenedorCheck = document.getElementById('contenedor_check');

        if (modalReserva && cajaNormativa && checkNormativa) {
            
            // Función que desbloquea el checkbox
            function habilitarCheckbox() {
                if (checkNormativa.disabled) {
                    checkNormativa.disabled = false;
                    
                    // Feedback visual de éxito
                    if (textoAyuda) {
                        textoAyuda.innerHTML = '<i class="ki-outline ki-check-circle fs-7 me-1 text-success"></i> <span class="text-success">{{ __("¡Gracias! Ya puedes marcar la casilla para confirmar.") }}</span>';
                    }
                    if (contenedorCheck) {
                        contenedorCheck.classList.add('bg-light-success', 'px-3', 'py-2', 'rounded');
                    }
                }
            }

            // 1. CUANDO EL MODAL SE ABRE (Aquí ya tiene altura real)
            modalReserva.addEventListener('shown.bs.modal', function () {
                // Si el texto es corto y no necesita scroll, se habilita solo
                if (cajaNormativa.scrollHeight <= cajaNormativa.clientHeight) {
                    habilitarCheckbox();
                }
            });

            // 2. CUANDO EL USUARIO HACE SCROLL
            cajaNormativa.addEventListener('scroll', function () {
                // Comprobamos si ha llegado al final (con margen de 2px)
                if (cajaNormativa.scrollTop + cajaNormativa.clientHeight >= cajaNormativa.scrollHeight - 2) {
                    habilitarCheckbox();
                }
            });

            // 3. (OPCIONAL) RESETEAR AL CERRAR EL MODAL
            // Si cancelan y vuelven a abrir, vuelve a estar bloqueado
            modalReserva.addEventListener('hidden.bs.modal', function () {
                checkNormativa.checked = false;
                checkNormativa.disabled = true;
                cajaNormativa.scrollTop = 0; // Volvemos el scroll arriba
                
                if (textoAyuda) {
                    textoAyuda.innerHTML = '<i class="ki-outline ki-arrow-down fs-7 me-1 text-danger"></i> <span class="text-danger">{{ __("Debes leer el documento (hacer scroll hasta el final) para poder aceptar.") }}</span>';
                }
                if (contenedorCheck) {
                    contenedorCheck.classList.remove('bg-light-success', 'px-3', 'py-2', 'rounded');
                }
            });
        }
    });
</script>
@endsection