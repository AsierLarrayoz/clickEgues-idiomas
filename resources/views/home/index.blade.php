@include('layout.head')


<body id="kt_body" class="header-fixed header-tablet-and-mobile-fixed" style="background-color: var(--bs-body-bg);">
    <div class="d-flex flex-column flex-root">
        <div class="page d-flex flex-row flex-column-fluid">
            <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
                
                @include('layout.header')

        
                <div class="content d-flex flex-column flex-column-fluid px-10 py-10">
                    <div class="container-xxl">
                        <h2 class="fw-bolder text-dark mb-7">{{__('Servicios')}}</h2>
                        <div class="row g-10 mb-15">
                            <div class="col-md-4">
                                <div class="card timefox-card hoverable h-100">
                                    <div class="card-body d-flex flex-column">
                                        <h3 class="card-title fw-bolder text-dark fs-2 mb-4">
                                             {{ __('Participación') }}
                                        </h3>
                                        <p class="text-gray-600 fw-semibold flex-grow-1">
                                            {{ __('Procesos de participacion') }}
                                        </p>
                                        
                                        <a href="{{  route('participacion.index') }}" class="btn btn-light-primary btn-sm mt-3 align-self-start">
                                            {{ __('Acceder') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                           
                            <div class="col-md-4">
                                <div class="card timefox-card hoverable h-100">
                                    <div class="card-body d-flex flex-column">
                                        <h3 class="card-title fw-bolder text-dark fs-2 mb-4">
                                             {{ __('Incidencias') }}
                                        </h3>
                                        <p class="text-gray-600 fw-semibold flex-grow-1">
                                            {{ __('Notifica incidencias')}}
                                        </p>
                                        
                                        <a href="{{ route('incidencias.create') }}" class="btn btn-light-primary btn-sm mt-3 align-self-start">
                                            {{ __('Acceder') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card timefox-card hoverable h-100">
                                    <div class="card-body d-flex flex-column">
                                        <h3 class="card-title fw-bolder text-dark fs-2 mb-4">
                                             {{ __('Reservas') }}
                                        </h3>
                                        <p class="text-gray-600 fw-semibold flex-grow-1">
                                            {{ __('Reservas de espacios') }}
                                        </p>
                                        
                                        <a href="{{ route('reservas.espacios.index')}}" class="btn btn-light-primary btn-sm mt-3 align-self-start">
                                            {{ __('Acceder') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            


                        </div>
                        

                        <h2 class="fw-bolder text-dark mb-7">{{__('Últimas Noticias')}}</h2>
                        <div class="row g-10">
                            @foreach($noticias as $noticia)
                            <div class="col-md-4">
                                <div class="card timefox-card h-100">
                                    <div class="card-body p-5 d-flex flex-column">
                                        <div class="mb-5">
                                            <div class="bgi-no-repeat bgi-size-cover rounded min-h-200px" style="background-image:url('{{ asset($noticia['imagen']) }}'); background-color: #eee;"></div>
                                        </div>
                                        <span class="badge bg-light-primary text-primary fw-bolder mb-3 align-self-start">{{ $noticia['fecha'] }}</span>
                                        <a href="{{ route('noticias.show', $noticia['id']) }}" class="fs-4 fw-bolder text-dark text-hover-primary mb-3 d-block">
                                            {{ $noticia['titulo'] }}
                                        </a>
                                        <p class="text-gray-600 fw-semibold fs-6 flex-grow-1">
                                            {{ $noticia['resumen'] }}
                                        </p>
                                    </div>
                                    <div class="card-footer pt-0 border-0 bg-transparent">
                                        <a href="{{ route('noticias.show', $noticia['id']) }}" class="btn btn-sm btn-primary">Leer más</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>
                </div>
        </div>
    </div>
    @include('layout.footer_scripts')
</body>
</html>