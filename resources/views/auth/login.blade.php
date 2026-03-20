@extends('layout.auth')

@section('content')
<div class="w-100">
    <div class="text-center mb-8 mb-md-10">
        <h1 class="text-dark fw-bold fs-3 fs-md-2 mb-2">{{__('Bienvenido a Click Egüés')}}</h1>
        <p class="text-muted fw-semibold fs-6 fs-md-5">{{__('Accede a tu cuenta municipal')}}</p>
    </div>

    <form class="form w-100" action="{{ route('login') }}" method="POST" novalidate>
        @csrf
        
        <div class="fv-row mb-6">
            <label class="form-label fw-bold text-dark mb-2">{{__('Correo Electrónico')}}</label>
            <div class="position-relative">
                <input 
                    type="email" 
                    placeholder="tu@email.com" 
                    name="email" 
                    autocomplete="off" 
                    class="form-control bg-light rounded-lg border-0 py-3 px-4 @error('email') is-invalid @enderror" 
                    value="{{ old('email') }}" 
                    required 
                    style="font-size: 1rem;"
                />
                @error('email')
                    <div class="invalid-feedback d-block mt-2">
                        <span class="text-danger fw-semibold">{{ $message }}</span>
                    </div>
                @enderror
            </div>
        </div>

        <div class="fv-row mb-6">
            <label class="form-label fw-bold text-dark mb-2">{{ __('Contraseña') }}</label>
            <div class="position-relative">
                <input 
                    type="password" 
                    name="password" 
                    autocomplete="off" 
                    class="form-control bg-light rounded-lg border-0 py-3 px-4 @error('password') is-invalid @enderror" 
                    required 
                    style="font-size: 1rem;"
                />
                @error('password')
                    <div class="invalid-feedback d-block mt-2">
                        <span class="text-danger fw-semibold">{{ $message }}</span>
                    </div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-7 gap-2">
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" value="1">
                <span class="form-check-label fw-semibold fs-6 text-dark ms-2">{{ __('Recuérdame') }}</span>
            </label>
            <a href="#" class="text-primary fw-semibold fs-6 text-hover-primary">{{ __('¿Olvidaste la contraseña?') }}</a>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-bold py-3 rounded-pill fs-6 mb-4 shadow-sm" style="transition: all 0.3s ease;">
            <span class="indicator-label">{{__('Iniciar Sesión')}}</span>
        </button>

        <div class="text-center">
            <span class="text-muted fw-semibold fs-6">{{ __('¿Aún no tienes cuenta?')}}</span>
            <a href="{{ route('register') }}" class="text-primary fw-bold fs-6 ms-1 text-hover-primary">{{ __('Regístrate aquí') }}</a>
        </div>
    </form>

    <div class="d-flex align-items-center my-6">
        <div class="flex-grow-1 border-top" style="border-color: #ebedf3 !important;"></div>
        <span class="px-3 text-muted fw-semibold fs-7">{{__('O')}}</span>
        <div class="flex-grow-1 border-top" style="border-color: #ebedf3 !important;"></div>
    </div>

    <div class="rounded-lg p-4 text-center" style="background-color: var(--bs-primary-light);">
        <p class="text-dark fw-semibold fs-7 mb-2">{{__('¿Problemas para acceder?')}}</p>
        <p class="text-muted fs-7 m-0">Contacta con el <a href="mailto:support@valle-eguies.es" class="text-primary fw-bold">soporte técnico</a></p>
    </div>
</div>

<style>
    /* Efectos de enfoque para los inputs usando el color corporativo */
    .form-control:focus {
        background-color: #ffffff !important;
        border: 1px solid var(--bs-primary) !important;
        box-shadow: 0 0 0 0.2rem rgba(242, 92, 5, 0.15) !important; /* Sombra naranja suave */
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(242, 92, 5, 0.25) !important;
    }
</style>
@endsection