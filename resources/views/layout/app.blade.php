@include('layout.head')

<body id="kt_body" class="d-flex flex-column min-vh-100" style="background-color: var(--bs-body-bg);">

    @include('layout.header')

    <main class="flex-grow-1 py-7">
        <div class="container-xxl px-5 px-md-8">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible d-flex align-items-center mb-6 rounded-3 border-0 shadow-sm">
                    <i class="ki-outline ki-shield-tick fs-4 me-3 text-success"></i>
                    <div class="fw-semibold">{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible d-flex align-items-center mb-6 rounded-3 border-0 shadow-sm">
                    <i class="ki-outline ki-cross-circle fs-4 me-3 text-danger"></i>
                    <div class="fw-semibold">{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </div>
    </main>

    @include('layout.footer_scripts')

</body>
</html>