@extends('layout.app')

@section('content')

{{-- Page header --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    {{-- Lado Izquierdo: Título y Migas de Pan --}}
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Configuración de Incidencias') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel admin') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Configuracion incidencias') }}</li>
            </ol>
        </nav>
    </div>

    {{-- Lado Derecho: Botones de Acción --}}
    <div class="d-flex align-items-center gap-2 gap-lg-3">
        <a href="{{ route('admin.gestor-incidencias.index') }}" class="btn btn-sm btn-primary rounded-pill fw-bold">
            <i class="ki-outline ki-arrow-right fs-4 me-1"></i> {{ __('Ir al Gestor de Incidencias') }}
        </a>
    </div>
</div>

{{-- Card con tabs --}}
<div class="card border-0 shadow-sm rounded-4">

    {{-- Tabs header --}}
    <div class="card-header border-bottom px-5 pt-5 pb-0">
        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x fs-7 fw-semibold border-0">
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

    <div class="card-body px-5 py-6">
        <div class="tab-content">

            {{-- TAB: Categorías --}}
            <div class="tab-pane fade show active" id="tab_categorias" role="tabpanel">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-6">
                    <div class="position-relative">
                        <i class="ki-outline ki-magnifier fs-5 position-absolute top-50 translate-middle-y ms-3 text-gray-400"></i>
                        <input type="text" data-kt-filter="search" class="form-control form-control-solid form-control-sm ps-10 w-200px rounded-pill" placeholder="{{ __('Buscar...') }}" />
                    </div>
                    <button class="btn btn-primary btn-sm rounded-pill d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modal_add_categoria">
                        <i class="ki-outline ki-plus fs-5"></i> {{ __('Nueva Categoría') }}
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 fs-7">
                        <thead>
                            <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                                <th class="px-4 py-3">{{ __('Nombre') }}</th>
                                <th class="py-3 d-none d-md-table-cell">{{ __('Departamento') }}</th>
                                <th class="py-3">{{ __('Urgencia') }}</th>
                                <th class="py-3 text-center">{{ __('Estado') }}</th>
                                <th class="py-3 px-4 text-end">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categorias as $cat)
                            <tr class="border-bottom border-gray-100">
                                <td class="px-4 py-3 fw-bold text-gray-800">{{ $cat->nombre }}</td>
                                <td class="py-3 text-muted d-none d-md-table-cell">{{ $cat->departamento->nombre ?? '—' }}</td>
                                <td class="py-3">
                                    @if($cat->nivelUrgencia)
                                    <span class="badge fw-semibold"
                                        style="background-color:{{ $cat->nivelUrgencia->color_hex }}20; color:{{ $cat->nivelUrgencia->color_hex }};">
                                        {{ $cat->nivelUrgencia->nombre }}
                                    </span>
                                    @else —
                                    @endif
                                </td>
                                <td class="py-3 text-center">
                                    <span class="badge fw-semibold {{ $cat->is_active ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                        {{ $cat->is_active ? __('Activo') : __('Inactivo') }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <button class="btn btn-sm btn-light rounded-2" data-bs-toggle="modal" data-bs-target="#modal_edit_categoria_{{ $cat->id }}">
                                            <i class="ki-outline ki-pencil fs-6 text-warning"></i>
                                        </button>
                                        <form action="{{ route('admin.configuracion.incidencias.categoria.destroy', $cat->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('{{ __('¿Borrar esta categoría?') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light rounded-2">
                                                <i class="ki-outline ki-trash fs-6 text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @include('admin.configuracion.incidencias.modales.edit_categoria', ['cat' => $cat])
                            @empty
                            <tr><td colspan="5" class="text-center py-10 text-muted">
                                <i class="ki-outline ki-category fs-2x d-block mb-2 text-gray-400"></i>
                                {{ __('No hay categorías.') }}
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB: Estados --}}
            <div class="tab-pane fade" id="tab_estados" role="tabpanel">
                <div class="d-flex align-items-center justify-content-between mb-6">
                    <p class="text-muted fs-7 mb-0">{{ __('Define el ciclo de vida de una incidencia.') }}</p>
                    <button class="btn btn-primary btn-sm rounded-pill d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modal_add_estado">
                        <i class="ki-outline ki-plus fs-5"></i> {{ __('Nuevo Estado') }}
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 fs-7">
                        <thead>
                            <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                                <th class="px-4 py-3">#</th>
                                <th class="py-3">{{ __('Estado') }}</th>
                                <th class="py-3 d-none d-md-table-cell">{{ __('Propiedades') }}</th>
                                <th class="py-3 px-4 text-end">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($estados as $estado)
                            <tr class="border-bottom border-gray-100">
                                <td class="px-4 py-3 text-muted fw-bold">{{ $estado->orden_visualizacion }}</td>
                                <td class="py-3">
                                    <span class="badge text-white fw-semibold px-3 py-2" style="background-color:{{ $estado->color_hex }};">
                                        {{ $estado->nombre }}
                                    </span>
                                </td>
                                <td class="py-3 d-none d-md-table-cell">
                                    <div class="d-flex flex-wrap gap-1">
                                        @if($estado->is_initial) <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold">{{ __('Inicial') }}</span> @endif
                                        @if($estado->is_final) <span class="badge bg-danger bg-opacity-10 text-danger fw-semibold">{{ __('Final') }}</span> @endif
                                        @if($estado->can_be_reopened) <span class="badge bg-warning bg-opacity-10 text-warning fw-semibold">{{ __('Reabrible') }}</span> @endif
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <button class="btn btn-sm btn-light rounded-2" data-bs-toggle="modal" data-bs-target="#modal_edit_estado_{{ $estado->id }}">
                                            <i class="ki-outline ki-pencil fs-6 text-warning"></i>
                                        </button>
                                        <form action="{{ route('admin.configuracion.incidencias.estado.destroy', $estado->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('{{ __('¿Borrar este estado?') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light rounded-2">
                                                <i class="ki-outline ki-trash fs-6 text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @include('admin.configuracion.incidencias.modales.edit_estado', ['estado' => $estado])
                            @empty
                            <tr><td colspan="4" class="text-center py-10 text-muted">
                                <i class="ki-outline ki-arrows-circle fs-2x d-block mb-2 text-gray-400"></i>
                                {{ __('No hay estados definidos.') }}
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB: Urgencias --}}
            <div class="tab-pane fade" id="tab_urgencias" role="tabpanel">
                <div class="d-flex align-items-center justify-content-between mb-6">
                    <p class="text-muted fs-7 mb-0">{{ __('Tiempos de respuesta (SLA) por nivel de urgencia.') }}</p>
                    <button class="btn btn-primary btn-sm rounded-pill d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modal_add_urgencia">
                        <i class="ki-outline ki-plus fs-5"></i> {{ __('Nuevo Nivel') }}
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 fs-7">
                        <thead>
                            <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                                <th class="px-4 py-3">{{ __('Código') }}</th>
                                <th class="py-3">{{ __('Nivel') }}</th>
                                <th class="py-3">{{ __('SLA') }}</th>
                                <th class="py-3 px-4 text-end">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($urgencias as $urgencia)
                            <tr class="border-bottom border-gray-100">
                                <td class="px-4 py-3 text-muted fw-semibold">{{ $urgencia->codigo }}</td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle flex-shrink-0" style="width:12px;height:12px;background:{{ $urgencia->color_hex }};"></span>
                                        <span class="fw-bold text-gray-800">{{ $urgencia->nombre }}</span>
                                    </div>
                                </td>
                                <td class="py-3">
                                    @if($urgencia->sla_horas)
                                        <span class="fw-bold text-gray-800">{{ $urgencia->sla_horas }}</span>
                                        <span class="text-muted ms-1">h</span>
                                    @else
                                        <span class="text-muted">{{ __('Sin límite') }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <button class="btn btn-sm btn-light rounded-2" data-bs-toggle="modal" data-bs-target="#modal_edit_urgencia_{{ $urgencia->id }}">
                                            <i class="ki-outline ki-pencil fs-6 text-warning"></i>
                                        </button>
                                        <form action="{{ route('admin.configuracion.incidencias.urgencia.destroy', $urgencia->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('{{ __('¿Borrar este nivel?') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light rounded-2">
                                                <i class="ki-outline ki-trash fs-6 text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @include('admin.configuracion.incidencias.modales.edit_urgencia', ['urgencia' => $urgencia])
                            @empty
                            <tr><td colspan="4" class="text-center py-10 text-muted">
                                <i class="ki-outline ki-warning-2 fs-2x d-block mb-2 text-gray-400"></i>
                                {{ __('No hay niveles de urgencia.') }}
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

@include('admin.configuracion.incidencias.modales.add_categoria')
@include('admin.configuracion.incidencias.modales.add_estado')
@include('admin.configuracion.incidencias.modales.add_urgencia')

@endsection