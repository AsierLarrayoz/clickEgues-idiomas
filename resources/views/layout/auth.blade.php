@include('layout.head')

<body id="kt_body" class="app-blank bgi-size-cover bgi-position-center bgi-no-repeat" style="background-color: var(--bs-body-bg);">
    
    @include('layout.header')
    
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <div class="d-flex flex-column flex-center flex-column-fluid p-10">
            
            <div class="bg-body d-flex flex-column flex-center rounded-4 w-100 w-md-500px p-10 shadow-lg timefox-card">
                <div class="d-flex flex-center flex-column align-items-stretch w-100">
                    
                    @yield('content')
                    
                </div>
            </div>
            
        </div>
    </div>
    
    @include('layout.footer_scripts')
</body>
</html>