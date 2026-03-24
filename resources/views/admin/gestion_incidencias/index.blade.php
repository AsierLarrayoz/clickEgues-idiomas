@extends('layout.app')

@section('content')
<div class="container-xxl py-10">
    
    {{-- Cabecera Responsiva --}}
    <div class="d-flex flex-column flex-sm-row flex-stack mb-8 gap-4">
        <div class="d-flex flex-column">
            <h1 class="text-dark fw-bolder fs-2 mb-2">{{ __('Bandeja de Incidencias') }}</h1>
            <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-1">
                <li class="breadcrumb-item text-muted"><a href="{{ route('admin.configuracion.incidencias.index') }}" class="text-muted text-hover-primary">{{ __('Configuración incidencias') }}</a></li>
                <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
                <li class="breadcrumb-item text-dark">{{ __('Incidencias Activas') }}</li>
            </ul>
        </div>
    </div>

    <div class="card timefox-card border-0 shadow-sm rounded-4">
        
        {{-- Buscador y Filtros (Adaptado para móvil) --}}
        <div class="card-header border-0 pt-6 d-flex flex-wrap gap-3">
            <div class="card-title m-0">
                <div class="d-flex align-items-center position-relative my-1">
                    <i class="ki-outline ki-magnifier fs-3 position-absolute ms-5"></i>
                    {{-- Le añadimos max-w-100 para que no desborde en móviles pequeños --}}
                    <input type="text" class="form-control form-control-solid w-100 w-md-250px ps-13 rounded-pill" placeholder="{{ __('Buscar por código...') }}" />
                </div>
            </div>
            
            <div class="card-toolbar m-0 d-flex flex-wrap gap-2">
                <a href="{{ route('admin.gestor-incidencias.historial') }}" class="btn btn-light-info rounded-pill fw-bolder text-nowrap d-flex align-items-center gap-2">
                    <i class="ki-outline ki-time fs-3 m-0"></i> 
                    <span class="d-none d-sm-inline">{{ __('Ver Historial') }}</span>
                </a>
                
                <button type="button" class="btn btn-light-primary rounded-pill fw-bolder text-nowrap d-flex align-items-center gap-2" 
                    data-kt-menu-trigger="click" 
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-outline ki-filter fs-3 m-0"></i> 
                    <span>{{ __('Filtros') }}</span>
                </button>

                {{-- Menú de Filtros (Se queda igual, el código de Metronic lo maneja bien) --}}
                <div class="menu menu-sub menu-sub-dropdown w-250px w-md-300px" data-kt-menu="true" id="kt_menu_incidencias_filter">
                    <div class="px-7 py-5">
                        <div class="fs-5 text-dark fw-bolder">{{ __('Opciones de Filtro') }}</div>
                    </div>
                    <div class="separator border-gray-200"></div>
                    <form action="{{ route('admin.gestor-incidencias.index') }}" method="GET">
                        <div class="px-7 py-5">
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
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('admin.gestor-incidencias.index') }}" class="btn btn-sm btn-light btn-active-light-primary me-2">{{ __('Limpiar') }}</a>
                                <button type="submit" class="btn btn-sm btn-primary">{{ __('Aplicar') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Tabla de Incidencias --}}
        <div class="card-body p-0 mt-4">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-4 mb-0">
                    <thead>
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase bg-light tracking-wider">
                            <th class="ps-4 ps-md-6 min-w-150px rounded-start">{{ __('Incidencia') }}</th>
                            <th class="d-none d-md-table-cell min-w-150px">{{ __('Categoría') }}</th>
                            <th class="d-none d-md-table-cell min-w-150px">{{ __('Ciudadano') }}</th>
                            <th class="d-none d-md-table-cell min-w-100px">{{ __('Estado') }}</th>
                            <th class="text-end pe-4 pe-md-6 min-w-100px rounded-end">{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 fw-semibold">
                        @forelse($incidencias as $incidencia)
                        <tr>
                            {{-- COLUMNA 1: Info (Móvil: Código, Fecha, Categoría y Ciudadano | PC: Solo Código y Fecha) --}}
                            <td class="ps-4 ps-md-6">
                                <div class="d-flex flex-column justify-content-center">
                                    <a href="{{ route('admin.gestor-incidencias.show', $incidencia->id) }}" class="text-gray-900 text-hover-primary fw-bolder mb-1 fs-6 text-nowrap">
                                        {{ $incidencia->codigo }}
                                    </a>
                                    <span class="text-muted fw-semibold d-block fs-8 fs-md-7 text-nowrap">
                                        <i class="ki-outline ki-calendar fs-8 me-1 d-md-none"></i>{{ $incidencia->created_at->format('d/m/Y H:i') }}
                                    </span>

                                    {{-- Solo Móvil: Categoría y Ciudadano --}}
                                    <div class="d-md-none mt-2 d-flex flex-column gap-1">
                                        <span class="text-dark fw-bold fs-7">{{ $incidencia->categoria->nombre }}</span>
                                        <span class="text-muted fs-8 text-truncate" style="max-width: 200px;">
                                            <i class="ki-outline ki-profile-user fs-8 me-1"></i>{{ $incidencia->ciudadano->nombre }} {{ $incidencia->ciudadano->apellido_uno }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            {{-- COLUMNA 2: Categoría (Solo PC) --}}
                            <td class="d-none d-md-table-cell">
                                <span class="text-dark fw-bold d-block fs-6">{{ $incidencia->categoria->nombre }}</span>
                                <span class="text-muted fs-7">{{ $incidencia->categoria->departamento->nombre ?? '' }}</span>
                            </td>

                            {{-- COLUMNA 3: Ciudadano (Solo PC) --}}
                            <td class="d-none d-md-table-cell">
                                <span class="text-dark fw-bold mb-1 fs-6 d-block">{{ $incidencia->ciudadano->nombre }} {{ $incidencia->ciudadano->apellido_uno }}</span>
                            </td>

                            {{-- COLUMNA 4: Estado (Solo PC) --}}
                            <td class="d-none d-md-table-cell">
                                <span class="badge rounded-pill px-3 py-2 text-white" style="background-color: {{ $incidencia->estado->color_hex ?? '#ccc' }};">
                                    {{ $incidencia->estado->nombre }}
                                </span>
                            </td>

                            {{-- COLUMNA 5: Acciones (Móvil: Estado + Botón | PC: Solo Botón) --}}
                            <td class="text-end pe-4 pe-md-6">
                                <div class="d-flex flex-column align-items-end justify-content-center gap-2">
                                    
                                    {{-- Solo Móvil: Etiqueta de Estado --}}
                                    <div class="d-md-none mb-1">
                                        <span class="badge rounded-pill px-2 py-1 text-white fs-8 text-nowrap" style="background-color: {{ $incidencia->estado->color_hex ?? '#ccc' }};">
                                            {{ $incidencia->estado->nombre }}
                                        </span>
                                    </div>

                                    {{-- Botón Gestionar (Móvil: Solo flecha | PC: Texto + Flecha) --}}
                                    <a href="{{ route('admin.gestor-incidencias.show', $incidencia->id) }}" class="btn btn-sm btn-light btn-active-light-primary rounded-pill d-inline-flex align-items-center justify-content-center text-nowrap" style="height: 32px; padding: 0 1rem;">
                                        <span class="d-none d-sm-inline me-1">{{ __('Gestionar') }}</span>
                                        <i class="ki-outline ki-arrow-right fs-4 m-0"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-10">
                                <i class="ki-outline ki-document text-muted fs-4x mb-4 d-block"></i>
                                <div class="text-muted fw-bold fs-5">{{ __('No hay incidencias en este momento.') }}</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($incidencias->hasPages())
                <div class="px-5 py-4 border-top">
                    {{ $incidencias->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection