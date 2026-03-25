@extends('layout.app')

@section('content')
<div class="container-xxl py-10">

    <!-- BLOQUE 1: CONFIGURACIÓN GLOBAL -->
    <h3 class="fw-bolder text-dark mb-7">{{ __('Configuración del Sistema') }}</h3>
    <div class="row g-8 mb-15">
        
        <!-- App Home -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-screen fs-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('App Home') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Organiza los botones y accesos directos que ven los ciudadanos al abrir la aplicación.') }}
                    </p>
                    <a href="{{ route('admin.configuracion.home.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Configurar') }}
                    </a>
                </div>
            </div>
        </div>
        

        <!-- Parámetros Incidencias -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-flag fs-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Maestro de Incidencias') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Gestiona las categorías de problemas, el flujo de estados y los tiempos SLA.') }}
                    </p>
                    <a href="{{ route('admin.incidencias.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Configurar') }}
                    </a>
                </div>
            </div>
        </div>
        

        <!-- Zonificación GIS -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-map fs-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Zonificación (GIS)') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Dibuja los polígonos de los barrios y concejos en el mapa para la derivación automática.') }}
                    </p>
                    <a href="{{ route('admin.zonas.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Configurar') }}
                    </a>
                </div>
            </div>
        </div>
        <!-- Procesos participativos -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-speakerphone fs-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Procesos Participativos') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Crea y gestiona consultas ciudadanas, presupuestos participativos y otros procesos de participación.') }}
                    </p>
                    <a href="{{ route('admin.participacion.procesos.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Configurar') }}
                    </a>
                </div>
            </div>
        </div>
        <!-- Asociaciones -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol symbol-50px mb-5">
                            <div class="symbol-label bg-light-primary">
                                <i class="ki-outline ki-profile-user fs-2x text-primary"></i> 
                            </div>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Asociaciones') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Gestiona las asociaciones de vecinos y otras entidades ciudadanas para mejorar la comunicación.') }}
                    </p>    
                    <a href="{{ route('admin.asociaciones.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Configurar') }}
                    </a>
                </div>
            </div>
        </div>
        <!-- Espacios Públicos -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-building fs-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Espacios Públicos') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Administra los espacios públicos de tu ciudad para la reserva de eventos, mantenimiento y más.') }}
                    </p>
                    <a href="{{ route('admin.reservas.espacios.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Configurar') }}
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Departaementos -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-data fs-2x text-primary"></i>   
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Departamentos') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Configura los departamentos y áreas de tu administración para organizar mejor los procesos internos.') }}
                    </p>
                    <a href="{{ route('admin.departamentos.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Configurar') }}
                    </a>
                </div>
            </div>
        </div>
        <!--Traducciones-->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-data fs-2x text-primary"></i>   
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Traducciones') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Completa los textos que faltan en cualquier idioma de la plataforma.') }}
                    </p>
                    <a href="{{ route('admin.traducciones.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Configurar') }}
                    </a>
                </div>
            </div>
        </div>
        {{-- Textos legales --}}
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-screen fs-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Textos legales') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Crea textos legales/informativos para usar dentro de la aplicacion') }}
                    </p>
                    <a href="{{ route('admin.configuracion.textos-legales.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Configurar') }}
                    </a>
                </div>
            </div>
        </div>

        

        
        
    </div>

    <!-- BLOQUE 2: USUARIOS Y SEGURIDAD -->
    <h3 class="fw-bolder text-dark mb-7">{{ __('Usuarios y Seguridad') }}</h3>
    <div class="row g-8 mb-15">
        
        <!-- Padrón y KYC -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-badge fs-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Padrón y Verificación') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Verifica manualmente a los ciudadanos, importa el censo y gestiona las identidades (KYC).') }}
                    </p>
                    <a href="#" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Gestionar') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Roles y Permisos -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-security-user fs-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Roles y Permisos') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Define los perfiles de los empleados públicos y otórgales acceso a diferentes módulos.') }}
                    </p>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Gestionar') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Auditoría Global -->
        <div class="col-md-4">
            <div class="card timefox-card hover-elevate-up h-100">
                <div class="card-body d-flex flex-column p-8">
                    <div class="symbol symbol-50px mb-5">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-outline ki-document fs-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bolder text-dark fs-3 mb-2">{{ __('Registros de Auditoría') }}</h3>
                    <p class="text-gray-600 fw-semibold mb-5 flex-grow-1">
                        {{ __('Revisa el historial de acciones del sistema. Control total sobre qué, quién y cuándo.') }}
                    </p>
                    <a href="#" class="btn btn-light-primary btn-sm rounded-pill align-self-start px-6">
                        {{ __('Ver Logs') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection