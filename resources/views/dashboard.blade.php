@extends('layout.app') {{-- Asumo que tu archivo principal se llama app.blade.php o layout.app --}}

@section('content')
<div class="col-xl-12">
    <!--begin::Card de Bienvenida-->
    <div class="card card-flush h-md-100 mb-5 mb-xl-10" style="background-color: #F1FAFF; background-image:url('{{ asset('assets/media/svg/shapes/top-green.png') }}')">
        <div class="card-body pt-9 pb-0">
            <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex flex-column">
                            <div class="d-flex align-items-center mb-2">
                                <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">Hola, {{ Auth::user()->nombre }}</a>
                                @if(Auth::user()->is_verified)
                                    <a href="#">
                                        <i class="ki-outline ki-verify fs-1 text-primary" data-bs-toggle="tooltip" title="Cuenta Verificada"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                <span class="d-flex align-items-center text-gray-400 me-5 mb-2">
                                <i class="ki-outline ki-profile-circle fs-4 me-1"></i>Ciudadano</span>
                                <span class="d-flex align-items-center text-gray-400 mb-2">
                                <i class="ki-outline ki-sms fs-4 me-1"></i>{{ Auth::user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Card de Bienvenida-->

    <!--begin::Alert de Verificación-->
    @if(!Auth::user()->is_verified)
        <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
            <i class="ki-outline ki-information-5 fs-2tx text-warning me-4"></i>
            <div class="d-flex flex-stack flex-grow-1">
                <div class="fw-semibold">
                    <h4 class="text-gray-900 fw-bold">Tu cuenta no está verificada</h4>
                    <div class="fs-6 text-gray-700">Para poder acceder a las <strong>Reservas de Espacios</strong> y <strong>Votaciones Ciudadanas</strong>, debes verificar tu DNI. Puedes hacerlo online subiendo una foto o acudiendo al Ayuntamiento.</div>
                </div>
                <a href="#" class="btn btn-warning px-6 align-self-center text-nowrap">Verificar Ahora</a>
            </div>
        </div>
    @endif
    <!--end::Alert de Verificación-->

    <!--begin::Accesos Rápidos (Widgets)
    <div class="row g-5 g-xl-10">
        <!-- Incidencias 
        <div class="col-md-4">
            <div class="card card-flush h-md-100">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-dark me-2 lh-1 ls-n2">Mis Incidencias</span>
                        <span class="text-gray-400 pt-1 fw-semibold fs-6">Reportes activos en el municipio</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <a href="{{ route('incidencias.create') }}" class="btn btn-sm btn-light-primary w-100">Reportar Nueva</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reservas 
        <div class="col-md-4">
            <div class="card card-flush h-md-100">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-dark me-2 lh-1 ls-n2">Reservas</span>
                        <span class="text-gray-400 pt-1 fw-semibold fs-6">Pistas, salas y servicios</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <a href="#" class="btn btn-sm btn-light-success w-100 {{ !Auth::user()->is_verified ? 'disabled' : '' }}">Explorar Espacios</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Participación 
        <div class="col-md-4">
            <div class="card card-flush h-md-100">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-dark me-2 lh-1 ls-n2">Participación</span>
                        <span class="text-gray-400 pt-1 fw-semibold fs-6">Votaciones y propuestas</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <a href="#" class="btn btn-sm btn-light-info w-100 {{ !Auth::user()->is_verified ? 'disabled' : '' }}">Ver Procesos</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Accesos Rápidos (Widgets)-->
</div>
@endsection