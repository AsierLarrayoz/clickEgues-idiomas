<header id="kt_app_header" class="app-header sticky-top" 
    style="background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid #eef0f3; height: 64px !important; min-height: 64px !important; z-index: 100;">

    <div class="container-xxl h-100 d-flex align-items-center justify-content-between gap-4 px-5 px-md-8">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-3 text-decoration-none flex-shrink-0">
            <div class="d-flex flex-column lh-1">
                <span class="fw-black text-primary" style="font-size:15px; letter-spacing:-0.3px;">CLICK EGÜÉS</span>
                <span class="text-muted fw-semibold" style="font-size:10px; letter-spacing:0.5px; text-transform:uppercase;">{{ __('Gestión Municipal') }}</span>
            </div>
        </a>

        {{-- Derecha: idioma + usuario --}}
        <div class="d-flex align-items-center gap-2 flex-shrink-0">

            {{-- Idioma --}}
            @php $locale = App::getLocale(); @endphp
            <a href="{{ route('locale.update', $locale == 'es' ? 'eu' : 'es') }}"
                class="btn btn-sm btn-light fw-semibold rounded-pill px-3 d-flex align-items-center gap-1"
                style="height:34px; font-size:11px; letter-spacing:0.4px;">
                <i class="ki-outline ki-geolocation fs-7 {{ $locale == 'eu' ? 'text-success' : 'text-primary' }}"></i>
                {{ $locale == 'es' ? 'EUS' : 'CAST' }}
            </a>

            {{-- Usuario autenticado --}}
            @auth
                <div class="dropdown">
                    <button class="btn p-0 border-0 bg-transparent position-relative"
                        data-bs-toggle="dropdown" data-bs-offset="0,8" aria-expanded="false">
                        <div class="symbol symbol-38px">
                            <div class="symbol-label fw-bold fs-5 bg-primary text-white rounded-circle border border-3 border-white shadow-sm">
                                {{ substr(Auth::user()->nombre, 0, 1) }}
                            </div>
                        </div>
                        @if(Auth::user()->is_verified)
                            <span class="position-absolute top-0 start-100 translate-middle bg-white rounded-circle d-flex align-items-center justify-content-center" style="width:16px;height:16px;margin-top:2px;margin-left:-8px;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" width="14" height="14" fill="#0095F6">
                                    <path d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708"/>
                                </svg>
                            </span>
                        @endif
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow rounded-3 border-0 py-2 mt-1" style="min-width:210px;">
                        <li class="px-3 pb-2 mb-1 border-bottom">
                            <div class="fw-bold text-gray-900 fs-7">{{ Auth::user()->nombre }}</div>
                            <div class="text-muted" style="font-size:11px;">{{ Auth::user()->email }}</div>
                        </li>
                        <li>
                            <a href="{{ route('dashboard') }}" class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2 px-3">
                                <i class="ki-outline ki-user fs-5 text-primary"></i> {{ __('Mi Perfil') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('incidencias.create') }}" class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2 px-3">
                                <i class="ki-outline ki-notification-bing fs-5 text-warning"></i> {{ __('Reportar incidencia') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.asociaciones.index') }}" class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2 px-3">
                                <i class="ki-outline ki-bank fs-5 text-info"></i> {{ __('Asociaciones') }}
                            </a>
                        </li>
                        @role('super-admin|tecnico')
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2 px-3">
                                <i class="ki-outline ki-shield-tick fs-5 text-success"></i> {{ __('Panel Admin') }}
                            </a>
                        </li>
                        @endrole
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2 px-3 text-danger">
                                    <i class="ki-outline ki-exit-right fs-5"></i> {{ __('Cerrar Sesión') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            @else
                {{-- No logueado --}}
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm rounded-pill px-5 fw-semibold" style="height:34px;">
                    {{ __('Acceder') }}
                </a>
            @endauth

        </div>
    </div>
</header>