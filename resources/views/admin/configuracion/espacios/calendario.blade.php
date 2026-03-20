@extends('layout.app')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" />
    <style>
        #calendar { min-height: 600px; height: calc(100vh - 250px); }
        .fc-event { cursor: pointer; }
    </style>
@endsection

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Calendario:') }} {{ $espacio->getTranslation('nombre', app()->getLocale()) }}</h1>
        <div class="text-muted fw-semibold fs-7">{{ __('Configura las franjas horarias en las que este espacio estará abierto.') }}</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.configuracion.espacios.index') }}" class="btn btn-light rounded-pill">
            <i class="ki-outline ki-arrow-left fs-4"></i> {{ __('Volver') }}
        </a>
        
    </div>
</div>

<div class="row g-5">
    {{-- Columna Izquierda: Listado de Reglas --}}
    <div class="col-xl-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header border-bottom px-6 py-4">
                <h3 class="card-title fw-bold fs-4 m-0">{{ __('Horarios Fijos de Apertura') }}</h3>
                <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center gap-2"
                    data-bs-toggle="modal" data-bs-target="#modal_nuevo_horario">
                    <i class="ki-outline ki-plus fs-4"></i> {{ __('Añadir Horario') }}
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4 mb-0">
                        <thead>
                            <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0 bg-light px-6">
                                <th class="ps-6">{{ __('Día') }}</th>
                                <th>{{ __('Horario') }}</th>
                                <th class="text-end pe-6">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $dias = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];
                            @endphp
                            @forelse($horarios as $horario)
                            <tr>
                                <td class="ps-6 fw-bold text-gray-800">{{ __($dias[$horario->dia_semana] ?? '') }}</td>
                                <td>
                                    <span class="badge badge-light-primary fw-bold fs-7">
                                        {{ \Carbon\Carbon::parse($horario->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($horario->end_time)->format('H:i') }}
                                    </span>
                                </td>
                                <td class="text-end pe-6">
                                    <button class="btn btn-icon btn-sm btn-light-warning"
                                        onclick="editHorario({{ $horario }})" title="{{ __('Editar') }}">
                                        <i class="ki-outline ki-pencil fs-6"></i>
                                    </button>
                                    <form action="{{ route('admin.configuracion.espacios.horarios.destroy', $horario->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('{{ __('¿Seguro que deseas eliminar esta franja horaria?') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-sm btn-light-danger" title="{{ __('Eliminar') }}">
                                            <i class="ki-outline ki-trash fs-6"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-10 text-muted">
                                    <i class="ki-outline ki-time fs-2x text-gray-400 d-block mb-3"></i>
                                    {{ __('El espacio está cerrado toda la semana.') }}<br>
                                    {{ __('Añade un horario para abrirlo.') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Columna Derecha: El Calendario Visual --}}
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-bottom px-6 py-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h3 class="card-title fw-bold fs-4 m-0">{{ __('Vista Interactiva') }}</h3>
                <div class="d-flex align-items-center gap-4 fs-7">
                    <span class="d-flex align-items-center gap-2 fw-semibold text-gray-600"><span class="rounded-circle" style="width:12px;height:12px;background:#f1faff;border:2px dashed #009ef7;"></span> {{ __('Apertura') }}</span>
                    <span class="d-flex align-items-center gap-2 fw-semibold text-gray-600"><span class="rounded-circle" style="width:12px;height:12px;background:#50cd89;"></span> {{ __('Reservas') }}</span>
                    <span class="d-flex align-items-center gap-2 fw-semibold text-gray-600"><span class="rounded-circle" style="width:12px;height:12px;background:#f1416c;"></span> {{ __('Cierres') }}</span>
                </div>
            </div>
            <div class="card-body p-6">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>

{{-- Modales (Llamamos a los que editamos hace un rato) --}}
@include('admin.configuracion.espacios.modales.nuevo_horario')
@include('admin.configuracion.espacios.modales.editar_horario')

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            locale: '{{ app()->getLocale() }}',
            initialView: 'timeGridWeek',
            slotMinTime: '06:00:00', // Empieza a pintar a las 6AM
            slotMaxTime: '23:00:00', // Termina a las 11PM
            allDaySlot: false,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            buttonText: {
                today: '{{ __("Hoy") }}',
                month: '{{ __("Mes") }}',
                week: '{{ __("Semana") }}',
                day: '{{ __("Día") }}'
            },
            events: '{{ route("admin.configuracion.espacios.eventos", $espacio) }}',
            eventClick: function (info) {
                const p = info.event.extendedProps;
                
                // Si hace clic en un borde azul (Apertura), se abre el modal para editarlo
                if (p.type === 'horario') {
                    document.getElementById('edit_horario_form').action = `/admin/configuracion/espacios/horarios/${p.horario_id}`;
                    document.getElementById('delete_horario_form').action = `/admin/configuracion/espacios/horarios/${p.horario_id}`;
                    
                    document.getElementById('edit_dia_semana').value = p.dia_semana;
                    document.getElementById('edit_start_time').value = p.start_time;
                    document.getElementById('edit_end_time').value = p.end_time;
                    
                    new bootstrap.Modal('#modal_editar_horario').show();
                } 
                // Si hace clic en un bloqueo rojo, le avisamos dónde gestionarlo
                else if (p.type === 'bloqueo') {
                    window.location.href = '{{ route("admin.configuracion.bloqueos.index") }}';
                }
            }
        });
        calendar.render();
    });

    // Función que se dispara desde los botones amarillos de la tabla izquierda
    function editHorario(horario) {
        document.getElementById('edit_horario_form').action = `/admin/configuracion/espacios/horarios/${horario.id}`;
        document.getElementById('delete_horario_form').action = `/admin/configuracion/espacios/horarios/${horario.id}`;
        
        document.getElementById('edit_dia_semana').value = horario.dia_semana;
        
        // Formateamos H:i (ej: 08:00:00 -> 08:00) para que el input type="time" lo pille bien
        document.getElementById('edit_start_time').value = horario.start_time.substring(0, 5);
        document.getElementById('edit_end_time').value = horario.end_time.substring(0, 5);
        
        new bootstrap.Modal('#modal_editar_horario').show();
    }
</script>
@endsection