@extends('layout.app')

@section('content')
<div class="mb-8 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="fw-bold text-gray-900 mb-2 fs-1">{{ __('Mis Reservas') }}</h1>
        <div class="text-muted fw-semibold fs-6">
            {{ __('Gestiona las reservas de instalaciones de tus asociaciones.') }}
        </div>
    </div>
    <a href="{{ route('reservas.espacios.index') }}" class="btn btn-primary rounded-pill fw-bold">
        <i class="ki-outline ki-plus fs-3"></i> {{ __('Nueva Reserva') }}
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-6 mb-0">
                <thead>
                    <tr class="border-bottom-2 border-gray-200 text-muted fw-bold fs-7 text-uppercase tracking-wider">
                        <th class="ps-6">{{ __('Fecha y Hora') }}</th>
                        <th>{{ __('Espacio') }}</th>
                        <th>{{ __('Asociación') }}</th>
                        <th>{{ __('Estado') }}</th>
                        <th class="text-end pe-6">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservas as $reserva)
                        @php
                            $isPast = \Carbon\Carbon::parse($reserva->start_at)->isPast();
                        @endphp
                        <tr>
                            <td class="ps-6">
                                <div class="d-flex flex-column">
                                    <span class="text-gray-900 fw-bold fs-6">{{ \Carbon\Carbon::parse($reserva->start_at)->translatedFormat('d M Y') }}</span>
                                    <span class="text-muted fw-semibold">
                                        {{ \Carbon\Carbon::parse($reserva->start_at)->format('H:i') }} - {{ \Carbon\Carbon::parse($reserva->end_at)->format('H:i') }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="text-gray-800 fw-bold d-block fs-6">{{ $reserva->espacio->getTranslation('nombre', app()->getLocale()) }}</span>
                            </td>
                            <td>
                                <span class="badge badge-light-info fw-bold">{{ $reserva->asociacion->nombre }}</span>
                            </td>
                            <td>
                                @if($isPast)
                                    <span class="badge badge-light-secondary">{{ __('Finalizada') }}</span>
                                @else
                                    <span class="badge badge-light-success">{{ __('Activa') }}</span>
                                @endif
                            </td>
                            <td class="text-end pe-6">
                                @if(!$isPast)
                                    <div class="d-flex justify-content-end gap-2">
                                        {{-- Botón Editar Observaciones --}}
                                        <button type="button" class="btn btn-icon btn-light-primary btn-sm rounded-circle" data-bs-toggle="modal" data-bs-target="#modal_editar_{{ $reserva->id }}" title="{{ __('Editar Observaciones') }}">
                                            <i class="ki-outline ki-pencil fs-4"></i>
                                        </button>

                                        {{-- Botón Cancelar (Eliminar) --}}
                                        <form action="{{ route('reservas.destroy', $reserva) }}" method="POST" onsubmit="return confirm('{{ __('¿Estás seguro de que deseas cancelar esta reserva? Esta acción no se puede deshacer.') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-icon btn-light-danger btn-sm rounded-circle" title="{{ __('Cancelar Reserva') }}">
                                                <i class="ki-outline ki-trash fs-4"></i>
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Modal para Editar Observaciones --}}
                                    <div class="modal fade" id="modal_editar_{{ $reserva->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow rounded-4 text-start">
                                                <form action="{{ route('reservas.update', $reserva) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header border-bottom px-7 py-5">
                                                        <h5 class="modal-title fw-bold">{{ __('Editar Observaciones') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body px-7 py-6">
                                                        <label class="form-label fw-semibold fs-6">{{ __('Notas para el ayuntamiento o conserje:') }}</label>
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
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-10">
                                <i class="ki-outline ki-calendar-remove fs-4x text-muted mb-4 d-block"></i>
                                <div class="text-muted fw-bold fs-5">{{ __('No tienes ninguna reserva.') }}</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($reservas->hasPages())
        <div class="card-footer border-0 pt-0 pb-6">
            {{ $reservas->links() }}
        </div>
    @endif
</div>
@endsection