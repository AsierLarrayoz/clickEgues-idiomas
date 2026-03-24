@extends('layout.app')

@section('content')

{{-- Cabecera --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Usuarios y Accesos') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Usuarios') }}</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.configuracion.usuarios.roles.index') }}" class="btn btn-primary btn-sm rounded-pill d-flex align-items-center gap-2">
        <i class="ki-outline ki-shield-tick fs-5"></i> {{ __('Roles y Permisos') }}
    </a>
</div>

{{-- Tabla --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-4 mb-0">
                <thead>
                    <tr class="text-start text-muted fw-bold fs-7 text-uppercase bg-light">
                        <th class="ps-4 rounded-start">{{ __('Usuario') }}</th>
                        <th class="d-none d-md-table-cell">{{ __('Email') }}</th>
                        <th>{{ __('Rol') }}</th>
                        <th class="text-end pe-4 rounded-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-semibold">
                    @foreach($usuarios as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-35px symbol-circle">
                                    <div class="symbol-label fw-bold bg-light-primary text-primary">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="text-gray-800 mb-1">{{ $user->name }}</span>
                                    {{-- Email debajo del nombre solo en móvil --}}
                                    <span class="text-muted fs-8 d-md-none">{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>
                        
                        <td class="d-none d-md-table-cell">
                            {{ $user->email }}
                        </td>
                        
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($user->getRoleNames() as $role)
                                    <span class="badge badge-light-primary fs-8 px-2 py-1">{{ ucfirst($role) }}</span>
                                @endforeach
                            </div>
                        </td>
                        
                        <td class="text-end pe-4">
                            {{-- Botón optimizado: En móvil es solo un icono cuadrado (btn-icon). En PC muestra texto. --}}
                            <button class="btn btn-sm btn-light-warning rounded-2 d-inline-flex align-items-center justify-content-center" 
                                    data-bs-toggle="modal" data-bs-target="#modal_access_{{ $user->id }}"
                                    title="{{ __('Gestionar acceso') }}"
                                    style="height: 32px;">
                                
                                <i class="fas fa-unlock fs-6 m-0"></i>
                                <span class="d-none d-md-inline ms-2">{{ __('Accesos') }}</span>
                                
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($usuarios->hasPages())
        <div class="px-5 py-4 border-top">
            {{ $usuarios->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Los modales siempre fuera de la tabla --}}
@foreach($usuarios as $user)
    @include('admin.configuracion.usuarios.modales.edit_access', ['user' => $user])
@endforeach

@endsection