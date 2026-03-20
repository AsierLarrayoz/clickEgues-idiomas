@extends('layout.app')

@section('content')
<div class="container-xxl py-10">
    <div class="d-flex flex-stack mb-8">
        <div class="d-flex flex-column">
            <h1 class="text-dark fw-bolder fs-2 mb-2">{{ __('Historial de Incidencias') }}</h1>
            <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-1">
                <li class="breadcrumb-item text-muted"><a href="{{ route('admin.gestor-incidencias.index') }}" class="text-muted text-hover-primary">{{ __('Incidencias activas') }}</a></li>
                <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
                <li class="breadcrumb-item text-dark">{{ __('Archivo Histórico') }}</li>
            </ul>
        </div>
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.gestor-incidencias.index') }}" class="btn btn-sm btn-light-primary rounded-pill">
                <i class="ki-outline ki-arrow-left fs-4 me-1"></i> {{ __('Volver a Activas') }}
            </a>
        </div>
    </div>

    {{-- Alerta informativa para el gestor --}}
    <div class="alert alert-dismissible bg-light-secondary d-flex flex-column flex-sm-row p-5 mb-10 border border-secondary">
        <i class="ki-outline ki-information-5 fs-2hx text-secondary me-4 mb-5 mb-sm-0"></i>
        <div class="d-flex flex-column pe-0 pe-sm-10">
            <h4 class="fw-semibold text-dark">{{ __('Información del Historial') }}</h4>
            <span>{{ __('Aquí se muestran las incidencias desestimadas y aquellas resueltas hace más de 7 días.') }}</span>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex align-items-center position-relative my-1">
                    <i class="ki-outline ki-magnifier fs-3 position-absolute ms-5"></i>
                    <input type="text" class="form-control form-control-solid w-250px ps-13 rounded-pill" placeholder="{{ __('Buscar en histórico...') }}" />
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
                            <th>{{ __('Motivo Cierre') }}</th>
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
                                <span class="text-muted fw-semibold d-block fs-7">{{ $incidencia->created_at->format('d/m/Y') }}</span>
                            </td>
                            <td>
                                <span class="text-dark fw-bold d-block fs-6">{{ $incidencia->categoria->nombre }}</span>
                                <span class="text-muted fs-7">{{ $incidencia->categoria->departamento->nombre ?? '' }}</span>
                            </td>
                            <td>
                                <span class="text-dark fw-bold mb-1 fs-6">{{ $incidencia->ciudadano->nombre }} {{ $incidencia->ciudadano->apellido_uno }}</span>
                            </td>
                            <td>
                                {{-- Si es desestimada suele ser gris, si es resuelta verde/azul --}}
                                <span class="badge rounded-pill px-3 py-2 text-white" style="background-color: {{ $incidencia->estado->color_hex ?? '#ccc' }}; opacity: 0.8;">
                                    {{ $incidencia->estado->nombre }}
                                </span>
                            </td>
                            <td>
                                {{-- Mostramos un resumen del último comentario de cierre si existe --}}
                                <span class="text-muted fs-7 italic">
                                    {{ Str::limit($incidencia->hilos()->latest()->first()->comentario ?? __('Sin observaciones'), 40) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.gestor-incidencias.show', $incidencia->id) }}" class="btn btn-light btn-sm rounded-pill px-4">
                                    <i class="ki-outline ki-eye fs-4 me-1"></i> {{ __('Ver Detalles') }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-10">
                                {{ __('El historial está vacío.') }}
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