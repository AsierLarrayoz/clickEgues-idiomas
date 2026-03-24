@extends('layout.app')

@section('content')

{{-- Cabecera --}}
<div class="mb-8 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-4">
    <div>
        <h1 class="fw-bold text-gray-900 mb-2 fs-1">{{ __('Mis Reservas') }}</h1>
        <div class="text-muted fw-semibold fs-6">
            {{ __('Gestiona las reservas de instalaciones de tus asociaciones.') }}
        </div>
    </div>
    {{-- align-self-start evita que el botón se estire ocupando toda la pantalla en móvil --}}
    <a href="{{ route('reservas.espacios.index') }}" class="btn btn-primary rounded-pill fw-bold text-nowrap d-flex align-items-center gap-2 align-self-start align-self-sm-auto">
        <i class="ki-outline ki-plus fs-3"></i> 
        <span>{{ __('Nueva Reserva') }}</span>
    </a>
</div>

{{-- Tabla de Reservas --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4 mb-0">
                <thead>
                    <tr class="border-bottom-2 border-gray-200 bg-light text-muted fw-bold text-uppercase tracking-wider fs-7">
                        {{-- En móvil esta columna se llamará "Reserva" y lo agrupará todo --}}
                        <th class="ps-4 ps-md-6 min-w-150px rounded-start">{{ __('Reserva') }}</th>
                        <th class="d-none d-md-table-cell min-w-150px">{{ __('Espacio') }}</th>
                        <th class="d-none d-md-table-cell min-w-100px">{{ __('Estado') }}</th>
                        <th class="text-end pe-4 pe-md-6 min-w-100px rounded-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservas as $reserva)
                        @php
                            $isPast = \Carbon\Carbon::parse($reserva->start_at)->isPast();
                        @endphp
                        <tr>
                            {{-- COLUMNA 1: INFO (Móvil: Espacio + Fecha + Asoc | PC: Solo Fecha) --}}
                            <td class="ps-4 ps-md-6">
                                <div class="d-flex flex-column justify-content-center">
                                    {{-- Solo móvil: Nombre del espacio arriba del todo --}}
                                    <span class="text-gray-900 fw-bold fs-5 d-md-none mb-1">
                                        {{ $reserva->espacio->getTranslation('nombre', app()->getLocale()) }}
                                    </span>

                                    {{-- Fecha y Hora (Visible en PC y Móvil) --}}
                                    <span class="text-gray-800 fw-bold fs-7 fs-md-6 text-nowrap">
                                        <i class="ki-outline ki-calendar fs-8 me-1 d-md-none"></i>{{ \Carbon\Carbon::parse($reserva->start_at)->translatedFormat('d M Y') }}
                                    </span>
                                    <span class="text-muted fw-semibold fs-8 fs-md-7 text-nowrap">
                                        <i class="ki-outline ki-time fs-8 me-1 d-md-none"></i>{{ \Carbon\Carbon::parse($reserva->start_at)->format('H:i') }} - {{ \Carbon\Carbon::parse($reserva->end_at)->format('H:i') }}
                                    </span>

                                    {{-- Solo móvil: Asociación abajo del todo --}}
                                    <span class="text-muted fs-8 d-md-none mt-1">
                                        <i class="ki-outline ki-profile-user fs-8 me-1"></i>{{ $reserva->asociacion->nombre }}
                                    </span>
                                </div>
                            </td>
                            
                            {{-- COLUMNA 2: ESPACIO Y ASOCIACIÓN (Solo PC) --}}
                            <td class="d-none d-md-table-cell">
                                <div class="d-flex flex-column">
                                    <span class="text-gray-800 fw-bold d-block fs-6">{{ $reserva->espacio->getTranslation('nombre', app()->getLocale()) }}</span>
                                    <span class="badge badge-light-info fw-bold align-self-start mt-1">{{ $reserva->asociacion->nombre }}</span>
                                </div>
                            </td>
                            
                            {{-- COLUMNA 3: ESTADO (Solo PC) --}}
                            <td class="d-none d-md-table-cell">
                                @if($isPast)
                                    <span class="badge badge-light-secondary">{{ __('Finalizada') }}</span>
                                @else
                                    <span class="badge badge-light-success">{{ __('Activa') }}</span>
                                @endif
                            </td>
                            
                            {{-- COLUMNA 4: ACCIONES (Móvil: Estado + Botones | PC: Solo Botones) --}}
                            <td class="text-end pe-4 pe-md-6">
                                <div class="d-flex flex-column align-items-end justify-content-center gap-2">
                                    
                                    {{-- Solo móvil: La etiqueta verde/gris se muestra aquí encima de los botones --}}
                                    <div class="d-md-none mb-1">
                                        @if($isPast)
                                            <span class="badge badge-light-secondary fs-8 px-2 py-1">{{ __('Finalizada') }}</span>
                                        @else
                                            <span class="badge badge-light-success fs-8 px-2 py-1">{{ __('Activa') }}</span>
                                        @endif
                                    </div>

                                    {{-- Botones de Acción --}}
                                    @if(!$isPast)
                                        <div class="d-flex justify-content-end gap-1 text-nowrap">
                                            {{-- Botón Editar: Te lleva al calendario en "Modo Edición" --}}
                                            <a href="{{ route('reservas.espacios.calendario', ['espacio' => $reserva->espacio_id, 'edit_reserva_id' => $reserva->id]) }}" 
                                            class="btn btn-icon btn-light-primary btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" 
                                            title="{{ __('Modificar horas o notas') }}" style="height: 32px; width: 32px;">
                                                <i class="ki-outline ki-pencil fs-5 m-0"></i>
                                            </a>

                                            <form action="{{ route('reservas.destroy', $reserva) }}" method="POST" onsubmit="return confirm('{{ __('¿Estás seguro de que deseas cancelar esta reserva? Esta acción no se puede deshacer.') }}');" class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-icon btn-light-danger btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" 
                                                        title="{{ __('Cancelar Reserva') }}" style="height: 32px; width: 32px;">
                                                    <i class="ki-outline ki-trash fs-5 m-0"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-10">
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
        <div class="card-footer border-0 pt-0 pb-6 px-6">
            {{ $reservas->links() }}
        </div>
    @endif
</div>

{{-- Modales fuera de la tabla --}}
@foreach($reservas as $reserva)
    @if(!\Carbon\Carbon::parse($reserva->start_at)->isPast())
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
    @endif
@endforeach

@endsection