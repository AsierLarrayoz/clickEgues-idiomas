@extends('layout.auth')

@section('content')
<div class="w-100">
    <div class="text-center mb-11">
        <h1 class="text-dark fw-bolder mb-3">{{ __('Registro de Ciudadano') }}</h1>
        <div class="text-muted fw-semibold fs-6">{{ __('Tus datos se verificarán con el Padrón Municipal') }}</div>
    </div>

    <form class="form w-100" action="{{ route('register') }}" method="POST">
        @csrf

        <div class="row g-3 mb-6">
            <div class="col-md-6">
                <input type="text" placeholder="{{ __('Nombre') }}" name="nombre" class="form-control bg-light rounded-lg border-0 py-3 px-4" value="{{ old('nombre') }}" required />
            </div>
            <div class="col-md-6">
                <input type="text" placeholder="{{ __('Primer Apellido') }}" name="apellido_uno" class="form-control bg-light rounded-lg border-0 py-3 px-4" value="{{ old('apellido_uno') }}" required />
            </div>
        </div>

        <div class="fv-row mb-6">
            <input type="text" placeholder="{{ __('DNI / NIE') }}" name="dni" class="form-control bg-light rounded-lg border-0 py-3 px-4 @error('dni') is-invalid @enderror" value="{{ old('dni') }}" required />
            @error('dni') <div class="invalid-feedback d-block mt-2"><span class="text-danger fw-semibold">{{ $message }}</span></div> @enderror
        </div>

        <div class="fv-row mb-6">
            <label class="form-label fs-6 fw-bold text-dark mb-2">{{ __('Fecha de Nacimiento') }}</label>
            <input type="date" name="fecha_nacimiento" class="form-control bg-light rounded-lg border-0 py-3 px-4" value="{{ old('fecha_nacimiento') }}" required />
        </div>

        <div class="fv-row mb-6">
            <input type="email" placeholder="{{ __('Correo Electrónico') }}" name="email" class="form-control bg-light rounded-lg border-0 py-3 px-4 @error('email') is-invalid @enderror" value="{{ old('email') }}" required />
            @error('email') <div class="invalid-feedback d-block mt-2"><span class="text-danger fw-semibold">{{ $message }}</span></div> @enderror
        </div>

        <div class="fv-row mb-6">
            <input type="password" placeholder="{{ __('Contraseña') }}" name="password" class="form-control bg-light rounded-lg border-0 py-3 px-4" required />
        </div>

        <div class="fv-row mb-8">
            <input type="password" placeholder="{{ __('Confirmar Contraseña') }}" name="password_confirmation" class="form-control bg-light rounded-lg border-0 py-3 px-4" required />
        </div>

        <div class="d-grid mb-10">
            <button type="submit" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm" style="transition: all 0.3s ease;">
                {{ __('Registrarme') }}
            </button>
        </div>

        <div class="text-center">
            <span class="text-muted fw-semibold fs-6">{{ __('¿Ya tienes cuenta?') }}</span>
            <a href="{{ route('login') }}" class="text-primary fw-bold fs-6 ms-1 text-hover-primary">{{ __('Inicia sesión') }}</a>
        </div>
    </form>
</div>

<style>
    /* Efectos de enfoque para mantener la coherencia con el login */
    .form-control:focus {
        background-color: #ffffff !important;
        border: 1px solid var(--bs-primary) !important;
        box-shadow: 0 0 0 0.2rem rgba(242, 92, 5, 0.15) !important;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(242, 92, 5, 0.25) !important;
    }
</style>
@endsection