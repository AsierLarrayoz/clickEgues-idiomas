@extends('layout.app')

@section('content')

{{-- Page header --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Roles y Permisos') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.configuracion.usuarios.index') }}" class="text-muted text-hover-primary">{{ __('Usuarios') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Roles y Permisos') }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-6">

    {{-- Columna izquierda: crear rol y permiso --}}
    <div class="col-lg-4 d-flex flex-column gap-5">

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5">
                <h6 class="fw-bold text-gray-800 mb-4 d-flex align-items-center gap-2">
                    <i class="ki-outline ki-shield-tick fs-5 text-primary"></i> {{ __('Nuevo Rol') }}
                </h6>
                <form action="{{ route('admin.configuracion.usuarios.roles.store') }}" method="POST">
                    @csrf
                    <div class="d-flex gap-2">
                        <input type="text" name="name" class="form-control form-control-solid form-control-sm rounded-pill flex-grow-1"
                            placeholder="Ej: editor" required>
                        <button class="btn btn-primary btn-sm rounded-pill px-4">{{ __('Crear') }}</button>
                    </div>
                </form>
            </div>
        </div>

        <!--<div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5">
                <h6 class="fw-bold text-gray-800 mb-4 d-flex align-items-center gap-2">
                    <i class="ki-outline ki-lock fs-5 text-success"></i> {{ __('Nuevo Permiso') }}
                </h6>
                <form action="{{ route('admin.configuracion.usuarios.permissions.store') }}" method="POST">
                    @csrf
                    <div class="d-flex gap-2">
                        <input type="text" name="name" class="form-control form-control-solid form-control-sm rounded-pill flex-grow-1"
                            placeholder="Ej: borrar_fotos" required>
                        <button class="btn btn-success btn-sm rounded-pill px-4">{{ __('Crear') }}</button>
                    </div>
                </form>
            </div>
        </div>-->

    </div>

    {{-- Columna derecha: permisos por rol --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-bottom px-5 py-4">
                <h5 class="fw-bold text-gray-900 mb-0">{{ __('Permisos por Rol') }}</h5>
            </div>
            <div class="card-body px-5 py-4">
                <div class="accordion accordion-icon-toggle" id="accordion_roles">
                    @foreach($roles as $role)
                    <div class="border rounded-3 mb-3 overflow-hidden">

                        <div class="d-flex align-items-center px-4 py-3 bg-light cursor-pointer"
                            data-bs-toggle="collapse" data-bs-target="#role_body_{{ $role->id }}">
                            <i class="ki-outline ki-arrow-right fs-5 text-muted me-3 accordion-icon"></i>
                            <span class="fw-bold text-gray-800 fs-6">{{ ucfirst($role->name) }}</span>
                            @if($role->name === 'super-admin')
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold ms-2">{{ __('Acceso total') }}</span>
                            @else
                                <span class="badge bg-light text-muted fw-semibold ms-2">
                                    {{ $role->permissions->count() }} {{ __('permisos') }}
                                </span>
                            @endif
                        </div>

                        <div id="role_body_{{ $role->id }}" class="collapse" data-bs-parent="#accordion_roles">
                            <div class="px-4 py-4">
                                @if($role->name === 'super-admin')
                                    <p class="text-muted fs-7 mb-0">{{ __('Este rol tiene acceso completo y no puede modificarse.') }}</p>
                                @else
                                    <form action="{{ route('admin.configuracion.usuarios.roles.sync', $role->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="row g-3 mb-5">
                                            @foreach($permissions as $permiso)
                                            <div class="col-12 col-sm-6 col-md-4">
                                                <label class="form-check form-check-custom form-check-solid form-check-sm">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="permissions[]" value="{{ $permiso->name }}"
                                                        {{ $role->hasPermissionTo($permiso->name) ? 'checked' : '' }}>
                                                    <span class="form-check-label fs-7 text-gray-700">{{ $permiso->name }}</span>
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                        <button class="btn btn-primary btn-sm rounded-pill px-5">
                                            {{ __('Guardar') }} · {{ $role->name }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>

@endsection