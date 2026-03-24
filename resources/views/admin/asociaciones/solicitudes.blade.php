@extends('layout.app')

@section('content')

{{-- Page header Responsivo --}}
<div class="d-flex flex-column flex-sm-row flex-wrap align-items-start align-items-sm-center justify-content-between gap-3 mb-7">
    <div>
        @role('super-admin')
            <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ $asociacion->nombre }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 fs-7">
                    <li class="breadcrumb-item"><a href="{{ route('admin.asociaciones.index') }}" class="text-muted text-hover-primary">{{ __('Asociaciones') }}</a></li>
                    <li class="breadcrumb-item active text-gray-500">{{ __('Miembros') }}</li>
                </ol>
            </nav>
        @endrole
    </div>
    <a href="{{ route('admin.asociaciones.index') }}" class="btn btn-light btn-sm rounded-pill d-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto">
        <i class="ki-outline ki-arrow-left fs-5 m-0"></i> <span>{{ __('Volver') }}</span>
    </a>
</div>

{{-- Tabla de Miembros --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed mb-0 fs-7">
                <thead>
                    <tr class="text-start bg-light text-uppercase text-muted fw-bold fs-8 tracking-wider">
                        <th class="ps-5 py-4 min-w-150px rounded-start">{{ __('Ciudadano') }}</th>
                        <th class="py-4 d-none d-md-table-cell min-w-100px">{{ __('Fecha Alta') }}</th>
                        <th class="py-4 min-w-80px">{{ __('Estado') }}</th>
                        <th class="py-4 pe-5 text-end min-w-150px rounded-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-semibold">
                    @forelse($miembros as $miembro)
                    <tr>
                        {{-- Ciudadano --}}
                        <td class="ps-5 py-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-35px symbol-circle flex-shrink-0 d-none d-sm-flex">
                                    <span class="symbol-label bg-light-info text-info fw-bold">
                                        {{ strtoupper(substr($miembro->nombre, 0, 1)) }}
                                    </span>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-gray-800 fs-6">{{ $miembro->nombre }}</span>
                                    <span class="text-muted fs-8">{{ $miembro->email }}</span>
                                    {{-- Info extra solo en móvil --}}
                                    @if($miembro->pivot->is_manager)
                                        <span class="text-primary fs-9 fw-bold d-md-none mt-1"><i class="ki-outline ki-shield-tick fs-9 me-1 text-primary"></i>{{ __('Responsable') }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Fecha (PC) --}}
                        <td class="py-4 text-muted d-none d-md-table-cell">
                            {{ $miembro->pivot->created_at->format('d/m/Y') }}
                        </td>

                        {{-- Estado --}}
                        <td class="py-4">
                            @if($miembro->pivot->estado_id == 1)
                                <span class="badge badge-light-warning fw-bold fs-8">{{ __('Pendiente') }}</span>
                            @elseif($miembro->pivot->estado_id == 2)
                                <span class="badge badge-light-success fw-bold fs-8">{{ __('Activo') }}</span>
                            @endif
                        </td>

                        {{-- Acciones (Botonera compacta) --}}
                        <td class="py-4 pe-5 text-end">
                            <div class="d-flex justify-content-end gap-1 flex-nowrap">
                                
                                {{-- Acción Responsable --}}
                                @if(!$miembro->pivot->is_manager)
                                    <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="m-0"
                                        onsubmit="return confirm('{{ __('¿Hacer responsable?') }}')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="accion" value="hacer_manager">
                                        <button type="submit" class="btn btn-icon btn-sm btn-light-primary rounded-2" title="{{ __('Hacer Responsable') }}" style="width:32px; height:32px;">
                                            <i class="las la-shield-alt"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="m-0"
                                        onsubmit="return confirm('{{ __('¿Quitar responsable?') }}')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="accion" value="quitar_manager">
                                        <button type="submit" class="btn btn-icon btn-sm btn-primary rounded-2" title="{{ __('Quitar Responsable') }}" style="width:32px; height:32px;">
                                            <i class="ki-outline ki-shield-cross fs-5 m-0"></i>
                                        </button>
                                    </form> 
                                @endif

                                {{-- Aceptar / Pausar --}}
                                @if($miembro->pivot->estado_id == 1)
                                    <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="m-0">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="accion" value="aceptar">
                                        <button type="submit" class="btn btn-icon btn-sm btn-light-success rounded-2" title="{{ __('Aceptar') }}" style="width:32px; height:32px;">
                                            <i class="bi bi-person-check-fill fs-1 m-0"></i>
                                        </button>
                                    </form>
                                @elseif($miembro->pivot->estado_id == 2)
                                    <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="m-0">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="accion" value="pendiente">
                                        <button type="submit" class="btn btn-icon btn-sm btn-light-warning rounded-2" title="{{ __('Pausar') }}" style="width:32px; height:32px;">
                                            <i class="bi bi-person-fill-dash fs-1 m-0"></i>
                                        </button>
                                    </form>
                                @endif

                                {{-- Expulsar / Denegar --}}
                                <form action="{{ route('admin.asociaciones.solicitudes.update', [$asociacion->id, $miembro->id]) }}" method="POST" class="m-0"
                                    onsubmit="return confirm('{{ __('¿Seguro?') }}')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="accion" value="denegar">
                                    <button type="submit" class="btn btn-icon btn-sm btn-light-danger rounded-2" title="{{ __('Expulsar') }}" style="width:32px; height:32px;">
                                        <i class="bi bi-person-fill-slash fs-1 m-0"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-muted">
                            <i class="ki-outline ki-people fs-2x d-block mb-3 text-gray-400"></i>
                            {{ __('No hay solicitudes ni miembros.') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection