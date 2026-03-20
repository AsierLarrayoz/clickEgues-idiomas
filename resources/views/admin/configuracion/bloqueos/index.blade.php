@extends('layout.app')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Festivos y Cierres Excepcionales') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.configuracion.espacios.index') }}" class="text-muted text-hover-primary">{{ __('Espacios') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Cierres') }}</li>
            </ol>
        </nav>
    </div>
    <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modal_nuevo_bloqueo">
        <i class="ki-outline ki-plus fs-4"></i> {{ __('Nuevo Cierre / Festivo') }}
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 fs-7">
                <thead>
                    <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                        <th class="px-5 py-4 w-250px">{{ __('Afecta a') }}</th>
                        <th class="py-4">{{ __('Desde') }}</th>
                        <th class="py-4">{{ __('Hasta') }}</th>
                        <th class="py-4">{{ __('Motivo') }}</th>
                        <th class="py-4 px-5 text-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bloqueos as $bloqueo)
                    <tr class="border-bottom border-gray-100">
                        <td class="px-5 py-4">
                            @if($bloqueo->espacio)
                                <span class="fw-bold text-gray-800"><i class="ki-outline ki-home fs-6 me-1 text-primary"></i> {{ $bloqueo->espacio->getTranslation('nombre', app()->getLocale()) }}</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger fw-bold px-3 py-2"><i class="ki-outline ki-map fs-6 me-1 text-danger"></i> {{ __('TODOS LOS ESPACIOS') }}</span>
                            @endif
                        </td>
                        <td class="py-4">
                            <div class="fw-bold text-gray-800">{{ \Carbon\Carbon::parse($bloqueo->start_at)->format('d/m/Y') }}</div>
                            <div class="text-muted fs-8">{{ \Carbon\Carbon::parse($bloqueo->start_at)->format('H:i') }}</div>
                        </td>
                        <td class="py-4">
                            <div class="fw-bold text-gray-800">{{ \Carbon\Carbon::parse($bloqueo->end_at)->format('d/m/Y') }}</div>
                            <div class="text-muted fs-8">{{ \Carbon\Carbon::parse($bloqueo->end_at)->format('H:i') }}</div>
                        </td>
                        <td class="py-4">
                            <span class="text-gray-700 fw-semibold">{{ $bloqueo->getTranslation('motivo', app()->getLocale()) }}</span>
                        </td>
                        <td class="py-4 px-5 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-sm btn-light-warning rounded-2 btn-icon" onclick="editBloqueo({{ $bloqueo }}, {{ json_encode($bloqueo->getTranslations('motivo')) }})" title="{{ __('Editar') }}">
                                    <i class="ki-outline ki-pencil fs-5"></i>
                                </button>
                                <form action="{{ route('admin.configuracion.bloqueos.destroy', $bloqueo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('¿Seguro que deseas eliminar este bloqueo? El espacio volverá a estar disponible en esas fechas.') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light-danger rounded-2 btn-icon">
                                        <i class="ki-outline ki-trash fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-muted">
                            <i class="ki-outline ki-calendar fs-2x d-block mb-3 text-gray-400"></i>
                            {{ __('No hay festivos ni cierres programados.') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Incluimos los Modales --}}
@include('admin.configuracion.bloqueos.modales.nuevo')
@include('admin.configuracion.bloqueos.modales.editar')

@endsection

@section('scripts')
<script>
// 1. Mostrar/Ocultar campos de hora según el checkbox
function toggleTimeInputs(containerId, isChecked) {
    const container = document.getElementById(containerId);
    container.style.display = isChecked ? 'none' : 'block';
}

// 2. Sincronizar fecha fin con fecha inicio
function syncDates(startId, endId) {
    const start = document.getElementById(startId).value;
    const endInput = document.getElementById(endId);
    if (start && (!endInput.value || endInput.value < start)) {
        endInput.value = start;
    }
}

// 3. Montar la fecha y hora final antes de enviar (Para ambos modales)
function buildFinalDateTime(prefix) {
    const startDate = document.getElementById(`${prefix}ui_start_date`).value;
    const endDate = document.getElementById(`${prefix}ui_end_date`).value;
    const isAllDay = document.getElementById(prefix === 'edit_' ? 'edit_is_all_day' : 'is_all_day').checked;

    let startTime = isAllDay ? '00:00:00' : (document.getElementById(`${prefix}ui_start_time`).value + ':00');
    let endTime = isAllDay ? '23:59:59' : (document.getElementById(`${prefix}ui_end_time`).value + ':00');

    // Si el usuario borra la hora, ponemos por defecto 00:00 y 23:59
    if (startTime === ':00') startTime = '00:00:00';
    if (endTime === ':00') endTime = '23:59:59';

    document.getElementById(prefix === 'edit_' ? 'edit_hidden_start_at' : 'hidden_start_at').value = `${startDate} ${startTime}`;
    document.getElementById(prefix === 'edit_' ? 'edit_hidden_end_at' : 'hidden_end_at').value = `${endDate} ${endTime}`;
}

// Attach form submit events
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('form_nuevo_bloqueo').addEventListener('submit', function() {
        buildFinalDateTime('');
    });

    document.getElementById('form_editar_bloqueo').addEventListener('submit', function() {
        buildFinalDateTime('edit_');
    });
});

// 4. Llenar Modal Editar con los datos
function editBloqueo(bloqueo, motivos) {
    document.getElementById('form_editar_bloqueo').action = `/admin/configuracion/bloqueos/${bloqueo.id}`;

    const sDate = bloqueo.start_at.substring(0, 10);
    const sTime = bloqueo.start_at.substring(11, 16);
    const eDate = bloqueo.end_at.substring(0, 10);
    const eTime = bloqueo.end_at.substring(11, 16);

    // Detectar si era "Todo el día"
    const isAllDay = (sTime === '00:00' && (eTime === '23:59' || eTime === '00:00'));
    const cbAllDay = document.getElementById('edit_is_all_day');
    
    cbAllDay.checked = isAllDay;
    toggleTimeInputs('edit_time_inputs_container', isAllDay);

    document.getElementById('edit_ui_start_date').value = sDate;
    document.getElementById('edit_ui_end_date').value = eDate;
    document.getElementById('edit_ui_start_time').value = isAllDay ? '08:00' : sTime;
    document.getElementById('edit_ui_end_time').value = isAllDay ? '20:00' : (eTime === '23:59' ? '20:00' : eTime);

    // Motivos
    Object.entries(motivos).forEach(([codigo, valor]) => {
        const el = document.getElementById(`edit_motivo_${codigo}`);
        if (el) el.value = valor;
    });

    new bootstrap.Modal('#modal_editar_bloqueo').show();
}
</script>
@endsection