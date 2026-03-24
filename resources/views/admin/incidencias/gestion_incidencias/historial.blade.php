@extends('layout.app')

@section('content')
<div class="container-xxl py-10">
    
    {{-- Cabecera Responsiva --}}
    <div class="d-flex flex-column flex-sm-row flex-stack mb-8 gap-4">
        <div class="d-flex flex-column">
            <h1 class="text-dark fw-bolder fs-2 mb-2">{{ __('Historial de Incidencias') }}</h1>
            <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-1">
                <li class="breadcrumb-item text-muted"><a href="{{ route('admin.gestor-incidencias.index') }}" class="text-muted text-hover-primary">{{ __('Incidencias activas') }}</a></li>
                <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
                <li class="breadcrumb-item text-dark">{{ __('Archivo Histórico') }}</li>
            </ul>
        </div>
        <div class="d-flex align-items-center align-self-start align-self-sm-auto">
            <a href="{{ route('admin.gestor-incidencias.index') }}" class="btn btn-sm btn-light-primary rounded-pill text-nowrap">
                <i class="ki-outline ki-arrow-left fs-4 me-1"></i> {{ __('Volver a Activas') }}
            </a>
        </div>
    </div>

    {{-- Alerta informativa para el gestor --}}
    <div class="alert alert-dismissible bg-light-secondary d-flex flex-column flex-sm-row p-5 mb-10 border border-secondary rounded-4">
        <i class="ki-outline ki-information-5 fs-2hx text-secondary me-4 mb-3 mb-sm-0 text-center text-sm-start"></i>
        <div class="d-flex flex-column pe-0 pe-sm-10 text-center text-sm-start">
            <h4 class="fw-semibold text-dark">{{ __('Información del Historial') }}</h4>
            <span class="fs-7">{{ __('Aquí se muestran las incidencias desestimadas y aquellas resueltas hace más de 7 días.') }}</span>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        
        {{-- Buscador adaptado a móvil --}}
        <div class="card-header border-0 pt-6">
            <div class="card-title w-100 w-md-auto m-0">
                <div class="d-flex align-items-center position-relative my-1 w-100">
                    <i class="ki-outline ki-magnifier fs-3 position-absolute ms-5"></i>
                    <input type="text" class="form-control form-control-solid w-100 w-md-250px ps-13 rounded-pill" placeholder="{{ __('Buscar en histórico...') }}" />
                </div>
            </div>
        </div>

        <div class="card-body p-0 mt-4">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-4 mb-0">
                    <thead>
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase bg-light tracking-wider">
                            <th class="ps-4 ps-md-6 min-w-150px rounded-start">{{ __('Incidencia') }}</th>
                            <th class="d-none d-md-table-cell min-w-150px">{{ __('Categoría') }}</th>
                            <th class="d-none d-md-table-cell min-w-150px">{{ __('Ciudadano') }}</th>
                            <th class="d-none d-md-table-cell min-w-200px">{{ __('Cierre') }}</th>
                            <th class="text-end pe-4 pe-md-6 min-w-100px rounded-end">{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 fw-semibold">
                        @forelse($incidencias as $incidencia)
                        <tr>
                            {{-- COLUMNA 1: Info Central (Móvil: Lo agrupa todo | PC: Solo Código y Fecha) --}}
                            <td class="ps-4 ps-md-6">
                                <div class="d-flex flex-column justify-content-center">
                                    <a href="{{ route('admin.gestor-incidencias.show', $incidencia->id) }}" class="text-gray-900 text-hover-primary fw-bolder mb-1 fs-6 text-nowrap">
                                        {{ $incidencia->codigo }}
                                    </a>
                                    <span class="text-muted fw-semibold d-block fs-8 fs-md-7 text-nowrap">
                                        <i class="ki-outline ki-calendar fs-8 me-1 d-md-none"></i>{{ $incidencia->created_at->format('d/m/Y') }}
                                    </span>

                                    {{-- Solo Móvil: Categoría, Ciudadano y Motivo de Cierre --}}
                                    <div class="d-md-none mt-2 d-flex flex-column gap-1">
                                        <span class="text-dark fw-bold fs-7">{{ $incidencia->categoria->nombre }}</span>
                                        <span class="text-muted fs-8">
                                            <i class="ki-outline ki-profile-user fs-8 me-1"></i>{{ $incidencia->ciudadano->nombre }}
                                        </span>
                                        <div class="mt-1 p-2 bg-light rounded text-muted fs-8 fst-italic text-truncate" style="max-width: 200px;" title="{{ $incidencia->hilos()->latest()->first()->comentario ?? __('Sin observaciones') }}">
                                            "{{ Str::limit($incidencia->hilos()->latest()->first()->comentario ?? __('Sin observaciones'), 30) }}"
                                        </div>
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

                            {{-- COLUMNA 4: Estado y Motivo Cierre Juntos (Solo PC) --}}
                            <td class="d-none d-md-table-cell">
                                <div class="d-flex flex-column align-items-start">
                                    <span class="badge rounded-pill px-2 py-1 text-white mb-1" style="background-color: {{ $incidencia->estado->color_hex ?? '#ccc' }}; opacity: 0.85;">
                                        {{ $incidencia->estado->nombre }}
                                    </span>
                                    <span class="text-muted fs-8 fst-italic text-truncate" style="max-width: 200px;" title="{{ $incidencia->hilos()->latest()->first()->comentario ?? __('Sin observaciones') }}">
                                        {{ Str::limit($incidencia->hilos()->latest()->first()->comentario ?? __('Sin observaciones'), 40) }}
                                    </span>
                                </div>
                            </td>

                            {{-- COLUMNA 5: Acciones (Móvil: Estado + Ojo | PC: Solo Botón "Ver Detalles") --}}
                            <td class="text-end pe-4 pe-md-6">
                                <div class="d-flex flex-column align-items-end justify-content-center gap-2">
                                    
                                    {{-- Solo Móvil: Etiqueta de Estado --}}
                                    <div class="d-md-none mb-1">
                                        <span class="badge rounded-pill px-2 py-1 text-white fs-8 text-nowrap" style="background-color: {{ $incidencia->estado->color_hex ?? '#ccc' }}; opacity: 0.85;">
                                            {{ $incidencia->estado->nombre }}
                                        </span>
                                    </div>

                                    {{-- Botón (Móvil: Círculo con ojo | PC: Botón completo) --}}
                                    <a href="{{ route('admin.gestor-incidencias.show', $incidencia->id) }}" class="btn btn-sm btn-light btn-active-light-primary rounded-pill d-inline-flex align-items-center justify-content-center text-nowrap" style="height: 32px; padding: 0 1rem;">
                                        <i class="ki-outline ki-eye fs-4 m-0"></i>
                                        <span class="d-none d-sm-inline ms-2">{{ __('Ver Detalles') }}</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-10">
                                <i class="ki-outline ki-folder-down fs-4x text-muted mb-4 d-block"></i>
                                <span class="text-muted fw-bold fs-5">{{ __('El historial está vacío.') }}</span>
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