@extends('layout.app')

@section('content')
<div class="container-xxl py-10">
    <div class="d-flex flex-stack mb-8">
        <div class="d-flex flex-column">
            <h1 class="text-dark fw-bolder fs-2 mb-2">{{ __('Bandeja de Incidencias') }}</h1>
            <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-1">
                <li class="breadcrumb-item text-muted"><a href="{{ route('admin.configuracion.incidencias.index') }}" class="text-muted text-hover-primary">{{ __('Configuracion incidencias') }}</a></li>
                <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
                <li class="breadcrumb-item text-dark">{{ __('Incidencias Activas') }}</li>
            </ul>
        </div>
    </div>

    <div class="card timefox-card border-0 shadow-sm">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex align-items-center position-relative my-1">
                    <i class="ki-outline ki-magnifier fs-3 position-absolute ms-5"></i>
                    <input type="text" class="form-control form-control-solid w-250px ps-13 rounded-pill" placeholder="{{ __('Buscar por código...') }}" />
                </div>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('admin.gestor-incidencias.historial') }}" class="btn btn-light-info rounded-pill fw-bolder me-3">
                    <i class="ki-outline ki-time fs-2"></i> {{ __('Ver Historial') }}
                </a>
                <button type="button" class="btn btn-light-primary rounded-pill fw-bolder" 
                    data-kt-menu-trigger="click" 
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-outline ki-filter fs-2"></i> {{ __('Filtros') }}
                </button>

                <div class="menu menu-sub menu-sub-dropdown w-250px w-md-300px" data-kt-menu="true" id="kt_menu_641ac44101571">
                    <div class="px-7 py-5">
                        <div class="fs-5 text-dark fw-bolder">{{ __('Opciones de Filtro') }}</div>
                    </div>

                    <div class="separator border-gray-200"></div>

                    <form action="{{ route('admin.gestor-incidencias.index') }}" method="GET">
                        <div class="px-7 py-5">
                            
                            {{-- Filtro por Estado --}}
                            <div class="mb-5">
                                <label class="form-label fw-bold">{{ __('Estado') }}:</label>
                                <select name="estado_id" class="form-select form-select-solid" data-kt-select2="true" data-placeholder="{{ __('Seleccionar estado') }}" data-allow-clear="true">
                                    <option value=""></option>
                                    @foreach($estados as $estado)
                                        <option value="{{ $estado->id }}" {{ request('estado_id') == $estado->id ? 'selected' : '' }}>
                                            {{ $estado->getTranslation('nombre', app()->getLocale()) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filtro por Categoría --}}
                            <div class="mb-5">
                                <label class="form-label fw-bold">{{ __('Categoría') }}:</label>
                                <select name="categoria_id" class="form-select form-select-solid" data-kt-select2="true" data-placeholder="{{ __('Seleccionar categoría') }}" data-allow-clear="true">
                                    <option value=""></option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" {{ request('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                            {{ $categoria->getTranslation('nombre', app()->getLocale()) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Acciones del filtro --}}
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('admin.gestor-incidencias.index') }}" class="btn btn-sm btn-light btn-active-light-primary me-2">{{ __('Limpiar') }}</a>
                                <button type="submit" class="btn btn-sm btn-primary">{{ __('Aplicar') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body py-4">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5">
                    <thead>
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                            <th>{{ __('Código / Fecha') }}</th>
                            <th>{{ __('Categoría') }}</th>
                            <th>{{ __('Ciudadano') }}</th>
                            <th>{{ __('Estado') }}</th>
                            <th class="text-end">{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 fw-semibold">
                        @forelse($incidencias as $incidencia)
                        <tr>
                            <td>
                                <a href="{{ route('admin.gestor-incidencias.show', $incidencia->id) }}" class="text-gray-800 text-hover-primary fw-bolder mb-1 fs-6">
                                    {{ $incidencia->codigo }}
                                </a>
                                <span class="text-muted fw-semibold text-muted d-block fs-7">{{ $incidencia->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td>
                                <span class="text-dark fw-bold d-block fs-6">{{ $incidencia->categoria->nombre }}</span>
                                <span class="text-muted fs-7">{{ $incidencia->categoria->departamento->nombre ?? '' }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="d-flex justify-content-start flex-column">
                                        <span class="text-dark fw-bold mb-1 fs-6">{{ $incidencia->ciudadano->nombre }} {{ $incidencia->ciudadano->apellido_uno }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 text-white" style="background-color: {{ $incidencia->estado->color_hex ?? '#ccc' }};">
                                    {{ $incidencia->estado->nombre }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.gestor-incidencias.show', $incidencia->id) }}" class="btn btn-light btn-active-light-primary btn-sm rounded-pill px-4">
                                    {{ __('Gestionar') }} <i class="ki-outline ki-arrow-right fs-4 ms-1"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-10">
                                {{ __('No hay incidencias en este momento.') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-5">
                {{ $incidencias->links() }}
            </div>
        </div>
    </div>
</div>
@endsection