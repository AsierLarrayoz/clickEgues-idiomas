@extends('layout.app')

@section('content')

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

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 fs-7">
                <thead>
                    <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                        <th class="px-5 py-4">{{ __('Usuario') }}</th>
                        <th class="py-4 d-none d-md-table-cell">{{ __('Email') }}</th>
                        <th class="py-4">{{ __('Rol') }}</th>
                        <th class="py-4 px-5 text-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $user)
                    <tr class="border-bottom border-gray-100">
                        <td class="px-5 py-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-36px symbol-circle flex-shrink-0">
                                    <div class="symbol-label fw-bold fs-6 bg-light-primary text-primary">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-bold text-gray-800">{{ $user->name }}</div>
                                    <div class="text-muted fs-8 d-md-none">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 text-muted d-none d-md-table-cell">{{ $user->email }}</td>
                        <td class="py-4">
                            @foreach($user->getRoleNames() as $role)
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold">{{ ucfirst($role) }}</span>
                            @endforeach
                        </td>
                        <td class="py-4 px-5 text-end">
                            <button class="btn btn-sm btn-light rounded-2" 
                                data-bs-toggle="modal" data-bs-target="#modal_access_{{ $user->id }}"
                                title="{{ __('Gestionar acceso') }}">
                                <i class="ki-outline ki-lock-open fs-6 text-warning"></i>
                            </button>
                        </td>
                    </tr>
                    @include('admin.configuracion.usuarios.modales.edit_access', ['user' => $user])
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

@endsection