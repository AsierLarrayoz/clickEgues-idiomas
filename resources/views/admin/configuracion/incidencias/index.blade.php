@extends('layout.app')

@section('content')

{{-- Page header --}}
<div class="d-flex flex-column flex-sm-row flex-wrap align-items-start align-items-sm-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Configuración de Incidencias') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel admin') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Configuración') }}</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex align-items-center w-100 w-sm-auto mt-3 mt-sm-0">
        <a href="{{ route('admin.gestor-incidencias.index') }}" class="btn btn-sm btn-primary rounded-pill fw-bold w-100 w-sm-auto text-center">
            <i class="ki-outline ki-arrow-right fs-4 me-1"></i> {{ __('Ir al Gestor') }}
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    {{-- Tabs header --}}
    <div class="card-header border-bottom px-3 px-md-5 pt-5 pb-0">
        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x fs-7 fw-semibold border-0 flex-nowrap text-nowrap" style="overflow-x: auto; overflow-y: hidden;">
            <li class="nav-item">
                <a class="nav-link text-active-primary pb-4 active" data-bs-toggle="tab" href="#tab_categorias">
                    <i class="ki-outline ki-category fs-5 me-2"></i>{{ __('Categorías') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-active-primary pb-4" data-bs-toggle="tab" href="#tab_estados">
                    <i class="ki-outline ki-arrows-circle fs-5 me-2"></i>{{ __('Estados') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-active-primary pb-4" data-bs-toggle="tab" href="#tab_urgencias">
                    <i class="ki-outline ki-warning-2 fs-5 me-2"></i>{{ __('Urgencias') }}
                </a>
            </li>
        </ul>
    </div>

    {{-- Reducimos padding en móvil (p-3) y lo subimos en PC (p-5) --}}
    <div class="card-body p-3 p-md-5 py-6">
        <div class="tab-content">

            {{-- ================================================= --}}
            {{-- TAB: CATEGORÍAS                                   --}}
            {{-- ================================================= --}}
            <div class="tab-pane fade show active" id="tab_categorias" role="tabpanel">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-6">
                    <div class="position-relative w-100 w-sm-auto">
                        <i class="ki-outline ki-magnifier fs-5 position-absolute top-50 translate-middle-y ms-3 text-gray-400"></i>
                        <input type="text" data-kt-filter="search" class="form-control form-control-solid form-control-sm ps-10 w-100 w-sm-200px rounded-pill" placeholder="{{ __('Buscar...') }}" />
                    </div>
                    <button class="btn btn-primary btn-sm rounded-pill d-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto" data-bs-toggle="modal" data-bs-target="#modal_add_categoria">
                        <i class="ki-outline ki-plus fs-5"></i> {{ __('Nueva Categoría') }}
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed mb-0 fs-7">
                        <thead>
                            <tr class="text-start bg-light text-uppercase text-muted fw-bold fs-8 tracking-wider">
                                <th class="ps-3 ps-md-4 py-3 rounded-start">{{ __('Categoría') }}</th>
                                <th class="py-3 d-none d-md-table-cell">{{ __('Dpto.') }}</th>
                                <th class="py-3 d-none d-md-table-cell">{{ __('Estado') }}</th>
                                <th class="py-3 pe-3 pe-md-4 text-end rounded-end">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categorias as $cat)
                            <tr class="border-bottom border-gray-100">
                                <td class="ps-3 ps-md-4 py-3">
                                    <div class="d-flex flex-column gap-1">
                                        <span class="fw-bold text-gray-800 fs-6">{{ $cat->nombre }}</span>
                                        <span class="text-muted fs-8 d-md-none">{{ $cat->departamento->nombre ?? 'Sin departamento' }}</span>
                                        
                                        {{-- Etiquetas SÓLO en móvil (en PC van en su propia columna) --}}
                                        <div class="d-flex d-md-none gap-1 mt-1 flex-wrap">
                                            @if($cat->nivelUrgencia)
                                            <span class="badge fw-semibold fs-9 px-2 py-1" style="background-color:{{ $cat->nivelUrgencia->color_hex }}20; color:{{ $cat->nivelUrgencia->color_hex }};">
                                                {{ $cat->nivelUrgencia->nombre }}
                                            </span>
                                            @endif
                                            <span class="badge fs-9 px-2 py-1 {{ $cat->is_active ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                                {{ $cat->is_active ? __('Activa') : __('Inactiva') }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="py-3 text-muted d-none d-md-table-cell">{{ $cat->departamento->nombre ?? '—' }}</td>
                                
                                <td class="py-3 d-none d-md-table-cell">
                                    <div class="d-flex flex-column align-items-start gap-1">
                                        @if($cat->nivelUrgencia)
                                        <span class="badge fw-semibold fs-8 px-2 py-1" style="background-color:{{ $cat->nivelUrgencia->color_hex }}20; color:{{ $cat->nivelUrgencia->color_hex }};">
                                            {{ $cat->nivelUrgencia->nombre }}
                                        </span>
                                        @endif
                                        <span class="badge fs-8 px-2 py-1 {{ $cat->is_active ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                            {{ $cat->is_active ? __('Activa') : __('Inactiva') }}
                                        </span>
                                    </div>
                                </td>
                                
                                <td class="py-3 pe-3 pe-md-4 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        {{-- min-width blinda el botón para que no se aplaste nunca --}}
                                        <button class="btn btn-icon btn-sm btn-light rounded-2 d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#modal_edit_categoria_{{ $cat->id }}" style="height: 32px; width: 32px; min-width: 32px;">
                                            <i class="ki-outline ki-pencil fs-6 text-warning m-0"></i>
                                        </button>
                                        <form action="{{ route('admin.configuracion.incidencias.categoria.destroy', $cat->id) }}" method="POST" class="m-0" onsubmit="return confirm('{{ __('¿Borrar esta categoría?') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-icon btn-sm btn-light rounded-2 d-inline-flex align-items-center justify-content-center" style="height: 32px; width: 32px; min-width: 32px;">
                                                <i class="ki-outline ki-trash fs-6 text-danger m-0"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-10 text-muted">
                                    <i class="ki-outline ki-category fs-2x d-block mb-2 text-gray-400"></i>
                                    {{ __('No hay categorías.') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- TAB: ESTADOS                                      --}}
            {{-- ================================================= --}}
            <div class="tab-pane fade" id="tab_estados" role="tabpanel">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-6">
                    <p class="text-muted fs-7 mb-0">{{ __('Define el ciclo de vida.') }}</p>
                    <button class="btn btn-primary btn-sm rounded-pill d-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto" data-bs-toggle="modal" data-bs-target="#modal_add_estado">
                        <i class="ki-outline ki-plus fs-5"></i> {{ __('Nuevo Estado') }}
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed mb-0 fs-7">
                        <thead>
                            <tr class="text-start bg-light text-uppercase text-muted fw-bold fs-8 tracking-wider">
                                <th class="ps-3 ps-md-4 py-3 rounded-start" style="width: 30px;">#</th>
                                <th class="py-3">{{ __('Estado') }}</th>
                                <th class="py-3 pe-3 pe-md-4 text-end rounded-end">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($estados as $estado)
                            <tr class="border-bottom border-gray-100">
                                <td class="ps-3 ps-md-4 py-3 text-muted fw-bold">{{ $estado->orden_visualizacion }}</td>
                                <td class="py-3">
                                    <div class="d-flex flex-column align-items-start gap-1">
                                        <span class="badge text-white fw-semibold px-2 py-1 fs-8" style="background-color:{{ $estado->color_hex }};">
                                            {{ $estado->nombre }}
                                        </span>
                                        <div class="d-flex flex-wrap gap-1">
                                            @if($estado->is_initial) <span class="badge bg-primary bg-opacity-10 text-primary fs-9 px-1 py-1">{{ __('Inicial') }}</span> @endif
                                            @if($estado->is_final) <span class="badge bg-danger bg-opacity-10 text-danger fs-9 px-1 py-1">{{ __('Final') }}</span> @endif
                                            @if($estado->can_be_reopened) <span class="badge bg-warning bg-opacity-10 text-warning fs-9 px-1 py-1">{{ __('Reabrible') }}</span> @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 pe-3 pe-md-4 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <button class="btn btn-icon btn-sm btn-light rounded-2 d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#modal_edit_estado_{{ $estado->id }}" style="height: 32px; width: 32px; min-width: 32px;">
                                            <i class="ki-outline ki-pencil fs-6 text-warning m-0"></i>
                                        </button>
                                        <form action="{{ route('admin.configuracion.incidencias.estado.destroy', $estado->id) }}" method="POST" class="m-0" onsubmit="return confirm('{{ __('¿Borrar este estado?') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-icon btn-sm btn-light rounded-2 d-inline-flex align-items-center justify-content-center" style="height: 32px; width: 32px; min-width: 32px;">
                                                <i class="ki-outline ki-trash fs-6 text-danger m-0"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-10 text-muted">
                                    <i class="ki-outline ki-arrows-circle fs-2x d-block mb-2 text-gray-400"></i>
                                    {{ __('No hay estados.') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- TAB: URGENCIAS                                    --}}
            {{-- ================================================= --}}
            <div class="tab-pane fade" id="tab_urgencias" role="tabpanel">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-6">
                    <p class="text-muted fs-7 mb-0">{{ __('Tiempos de respuesta (SLA).') }}</p>
                    <button class="btn btn-primary btn-sm rounded-pill d-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto" data-bs-toggle="modal" data-bs-target="#modal_add_urgencia">
                        <i class="ki-outline ki-plus fs-5"></i> {{ __('Nuevo Nivel') }}
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed mb-0 fs-7">
                        <thead>
                            <tr class="text-start bg-light text-uppercase text-muted fw-bold fs-8 tracking-wider">
                                <th class="ps-3 ps-md-4 py-3 rounded-start">{{ __('Nivel') }}</th>
                                <th class="py-3 pe-3 pe-md-4 text-end rounded-end">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($urgencias as $urgencia)
                            <tr class="border-bottom border-gray-100">
                                <td class="ps-3 ps-md-4 py-3">
                                    <div class="d-flex flex-column gap-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="rounded-circle flex-shrink-0" style="width:10px;height:10px;background:{{ $urgencia->color_hex }};"></span>
                                            <span class="fw-bold text-gray-800 fs-6">{{ $urgencia->nombre }}</span>
                                        </div>
                                        <div class="fs-8 text-muted">
                                            <span class="fw-semibold">{{ $urgencia->codigo }}</span> •
                                            @if($urgencia->sla_horas)
                                                <i class="ki-outline ki-time fs-8 mx-1"></i>{{ $urgencia->sla_horas }}h
                                            @else
                                                <i class="ki-outline ki-infinity fs-8 mx-1"></i>{{ __('Sin límite') }}
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 pe-3 pe-md-4 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <button class="btn btn-icon btn-sm btn-light rounded-2 d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#modal_edit_urgencia_{{ $urgencia->id }}" style="height: 32px; width: 32px; min-width: 32px;">
                                            <i class="ki-outline ki-pencil fs-6 text-warning m-0"></i>
                                        </button>
                                        <form action="{{ route('admin.configuracion.incidencias.urgencia.destroy', $urgencia->id) }}" method="POST" class="m-0" onsubmit="return confirm('{{ __('¿Borrar este nivel?') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-icon btn-sm btn-light rounded-2 d-inline-flex align-items-center justify-content-center" style="height: 32px; width: 32px; min-width: 32px;">
                                                <i class="ki-outline ki-trash fs-6 text-danger m-0"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center py-10 text-muted">
                                    <i class="ki-outline ki-warning-2 fs-2x d-block mb-2 text-gray-400"></i>
                                    {{ __('No hay niveles.') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Modales fuera de la tabla --}}
@include('admin.configuracion.incidencias.modales.add_categoria')
@include('admin.configuracion.incidencias.modales.add_estado')
@include('admin.configuracion.incidencias.modales.add_urgencia')

@foreach($categorias as $cat)
    @include('admin.configuracion.incidencias.modales.edit_categoria', ['cat' => $cat])
@endforeach

@foreach($estados as $estado)
    @include('admin.configuracion.incidencias.modales.edit_estado', ['estado' => $estado])
@endforeach

@foreach($urgencias as $urgencia)
    @include('admin.configuracion.incidencias.modales.edit_urgencia', ['urgencia' => $urgencia])
@endforeach

@endsection