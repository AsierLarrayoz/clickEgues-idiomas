@extends('layout.app')

@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Espacios') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Espacios') }}</li>
            </ol>
        </nav>
    </div>
    <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center gap-2"
        data-bs-toggle="modal" data-bs-target="#modal_nuevo_espacio">
        <i class="ki-outline ki-plus fs-4"></i> {{ __('Nuevo Espacio') }}
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 fs-7">
                <thead>
                    <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                        <th class="px-5 py-4 w-300px">{{ __('Espacio') }}</th>
                        <th class="py-4 d-none d-md-table-cell">{{ __('Configuración de Reservas') }}</th>
                        <th class="py-4 text-center">{{ __('Estado') }}</th>
                        <th class="py-4 px-5 text-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($espacios as $espacio)
                    <tr class="border-bottom border-gray-100">
                        <td class="px-5 py-4">
                            <div class="fw-bold text-gray-800 fs-6">{{ $espacio->getTranslation('nombre', app()->getLocale()) }}</div>
                            <div class="text-muted fs-8 d-none d-md-block">{{ Str::limit($espacio->getTranslation('descripcion', app()->getLocale()), 60) }}</div>
                        </td>
                        
                        {{-- Resumen de las reglas matemáticas que configuró el Admin --}}
                        <td class="py-4 d-none d-md-table-cell text-muted">
                            <div class="d-flex flex-column gap-1 fs-8">
                                <span><i class="ki-outline ki-clock text-gray-500 me-1"></i> {{ __('Slots de') }} <strong>{{ $espacio->duracion_slot_minutos }} min</strong></span>
                                <span><i class="ki-outline ki-chart-pie-simple text-gray-500 me-1"></i> {{ __('Máx.') }} <strong>{{ $espacio->max_slots_reserva }}</strong> {{ __('slots seguidos') }}</span>
                                <span><i class="ki-outline ki-calendar-tick text-gray-500 me-1"></i> {{ __('Visible a') }} <strong>{{ $espacio->dias_visibles_futuro }} {{ __('días') }}</strong></span>
                                <span><i class="ki-outline ki-timer text-gray-500 me-1"></i> {{ __('Antelación de') }} <strong>{{ $espacio->antelacion_minima_horas }}h</strong></span>
                            </div>
                        </td>

                        <td class="py-4 text-center">
                            <span class="badge fw-semibold px-3 py-2 {{ $espacio->is_active ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                {{ $espacio->is_active ? __('Activo') : __('Inactivo') }}
                            </span>
                        </td>
                        <td class="py-4 px-5 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.configuracion.espacios.calendario', $espacio) }}"
                                    class="btn btn-sm btn-light-primary rounded-2 px-3" title="{{ __('Gestionar Calendario') }}">
                                    <i class="ki-outline ki-calendar fs-5"></i> {{ __('Horarios') }}
                                </a>
                                <button class="btn btn-sm btn-light-warning rounded-2 btn-icon"
                                    onclick="editEspacio({{ $espacio }}, {{ json_encode($espacio->getTranslations('nombre')) }}, {{ json_encode($espacio->getTranslations('descripcion')) }})"
                                    title="{{ __('Editar') }}">
                                    <i class="ki-outline ki-pencil fs-5"></i>
                                </button>
                                <form action="{{ route('admin.configuracion.espacios.destroy', $espacio->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('{{ __('¿Seguro que deseas borrar este espacio? Se perderán sus reglas y bloqueos.') }}')">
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
                        <td colspan="4" class="text-center py-12 text-muted">
                            <i class="ki-outline ki-home fs-2x d-block mb-3 text-gray-400"></i>
                            {{ __('No hay espacios creados todavía.') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Nuevo --}}
<div class="modal fade" id="modal_nuevo_espacio" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.configuracion.espacios.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom px-7 py-5">
                    <h5 class="modal-title fw-bold text-gray-900">{{ __('Añadir Nuevo Espacio') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-7 py-6">
                    @include('admin.configuracion.espacios.modales.form_fields')
                </div>
                <div class="modal-footer border-top px-7 py-5 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-6" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-8">{{ __('Guardar Espacio') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Editar --}}
<div class="modal fade" id="modal_editar_espacio" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="form_editar_espacio" method="POST">
                @csrf @method('PUT')
                <div class="modal-header border-bottom px-7 py-5">
                    <h5 class="modal-title fw-bold text-gray-900">{{ __('Editar Espacio') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-7 py-6">
                    @include('admin.configuracion.espacios.modales.form_fields', ['prefix' => 'edit_'])
                </div>
                <div class="modal-footer border-top px-7 py-5 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-6" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-8">{{ __('Guardar Cambios') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function editEspacio(espacio, nombres, descripciones) {
        document.getElementById('form_editar_espacio').action = `/admin/configuracion/espacios/${espacio.id}`;

        // Textos multi-idioma
        Object.entries(nombres).forEach(([codigo, valor]) => {
            const el = document.getElementById(`edit_nombre_${codigo}`);
            if (el) el.value = valor;
        });

        Object.entries(descripciones).forEach(([codigo, valor]) => {
            const el = document.getElementById(`edit_descripcion_${codigo}`);
            if (el) el.value = valor;
        });

        // Nuevos campos de configuración
        document.getElementById('edit_duracion_slot_minutos').value = espacio.duracion_slot_minutos;
        document.getElementById('edit_max_slots_reserva').value = espacio.max_slots_reserva;
        document.getElementById('edit_antelacion_minima_horas').value = espacio.antelacion_minima_horas;
        document.getElementById('edit_dias_visibles_futuro').value = espacio.dias_visibles_futuro;

        // Estado activo
        document.getElementById('edit_is_active').checked = !!espacio.is_active;

        new bootstrap.Modal('#modal_editar_espacio').show();
    }
</script>
@endsection