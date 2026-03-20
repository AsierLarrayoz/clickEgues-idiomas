@extends('layout.app')

@section('content')

{{-- Page header --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    @role('super-admin')
        <div>
            <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ $asociacion->nombre }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 fs-7">
                    <li class="breadcrumb-item"><a href="{{ route('admin.asociaciones.index') }}" class="text-muted text-hover-primary">{{ __('Asociaciones') }}</a></li>
                    <li class="breadcrumb-item active text-gray-500">{{ __('Miembros') }}</li>
                </ol>
            </nav>
        </div>
    @endrole
    <a href="{{ route('admin.asociaciones.index') }}" class="btn btn-light btn-sm rounded-pill d-flex align-items-center gap-2">
        <i class="ki-outline ki-arrow-left fs-5"></i> {{ __('Volver') }}
    </a>
</div>

{{-- Tabla --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 fs-7">
                <thead>
                    <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                        <th class="px-5 py-4">{{ __('Ciudadano') }}</th>
                        <th class="py-4 d-none d-md-table-cell">{{ __('Fecha') }}</th>
                        <th class="py-4">{{ __('Estado') }}</th>
                        <th class="py-4 px-5 text-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($miembros as $miembro)
                    <tr class="border-bottom border-gray-100">
                        <td class="px-5 py-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-38px symbol-circle flex-shrink-0">
                                    <span class="symbol-label bg-light-info text-info fw-bold">
                                        {{ substr($miembro->nombre, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <div class="fw-bold text-gray-800">{{ $miembro->nombre }}</div>
                                    <div class="text-muted fs-8">{{ $miembro->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 text-muted d-none d-md-table-cell">
                            {{ $miembro->pivot->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="py-4">
                            @if($miembro->pivot->estado_id == 1)
                                <span class="badge bg-warning bg-opacity-10 text-warning fw-semibold">{{ __('Pendiente') }}</span>
                            @elseif($miembro->pivot->estado_id == 2)
                                <span class="badge bg-success bg-opacity-10 text-success fw-semibold">{{ __('Activo') }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-5 text-end">
                            <div class="d-flex justify-content-end gap-1">
                                @if(!$miembro->pivot->is_manager)
                                    <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('{{ __('¿Estás seguro de hacer a este usuario responsable? Tendrá permisos para gestionar la asociación.') }}')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="accion" value="hacer_manager">
                                        <button type="submit" class="btn btn-sm btn-light rounded-2 text-primary fw-semibold" title="{{ __('Hacer Responsable') }}">
                                            <i class="ki-outline fs-6"></i>
                                            <span class="d-none d-md-inline">{{ __('Hacer Responsable') }}</span>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('{{ __('¿Estás seguro de quitar el rol de responsable a este usuario?') }}')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="accion" value="quitar_manager">
                                        <button type="submit" class="btn btn-sm btn-light rounded-2 text-gray fw-semibold" title="{{ __('Quitar Responsable') }}">
                                            <i class="ki-outline fs-6"></i>
                                            <span class="d-none d-md-inline">{{ __('Quitar Responsable') }}</span>
                                        </button>
                                    </form> 
                                @endif

                                @if($miembro->pivot->estado_id == 1)
                                <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="accion" value="aceptar">
                                    <button type="submit" class="btn btn-sm btn-light rounded-2 text-gray fw-semibold">
                                        <i class="ki-outline ki-check fs-6"></i>
                                        <span class="d-none d-md-inline">{{ __('Aceptar') }}</span>
                                    </button>
                                </form>
                                @endif

                                @if($miembro->pivot->estado_id == 2)
                                <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="accion" value="pendiente">
                                    <button type="submit" class="btn btn-sm btn-light rounded-2 text-warning fw-semibold">
                                        <i class="ki-outline ki-pause fs-6"></i>
                                        <span class="d-none d-md-inline">{{ __('Pausar') }}</span>
                                    </button>
                                </form>
                                @endif

                                <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('{{ __('¿Seguro? El usuario tendrá que volver a solicitar el acceso.') }}')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="accion" value="denegar">
                                    <button type="submit" class="btn btn-sm btn-light rounded-2 text-danger fw-semibold">
                                        <i class="ki-outline ki-cross fs-6"></i>
                                        <span class="d-none d-md-inline">{{ __('Expulsar') }}</span>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-muted">
                            <i class="ki-outline ki-people fs-2x d-block mb-3 text-gray-400"></i>
                            {{ __('No hay solicitudes ni miembros en esta asociación.') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection