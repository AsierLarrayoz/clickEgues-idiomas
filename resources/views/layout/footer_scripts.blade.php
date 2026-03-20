{{-- Scripts globales --}}
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
<script src="{{ asset('assets/plugins/custom/fullcalendar/fullcalendar.bundle.js') }}"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

{{-- Footer --}}
<footer class="border-top mt-auto py-4" style="background:#fff;">
    <div class="container-xxl d-flex flex-wrap align-items-center justify-content-between gap-3">
        <span class="text-muted fw-semibold" style="font-size:12px;">
            &copy; {{ date('Y') }} · <span class="text-primary fw-bold">Click Egüés</span> · {{ __('Ayuntamiento del Valle de Egüés') }}
        </span>
        <div class="d-flex gap-4">
            <a href="#" class="text-muted text-hover-primary" style="font-size:12px;">{{ __('Privacidad') }}</a>
            <a href="#" class="text-muted text-hover-primary" style="font-size:12px;">{{ __('Aviso Legal') }}</a>
            <a href="#" class="text-muted text-hover-primary" style="font-size:12px;">{{ __('Accesibilidad') }}</a>
        </div>
    </div>
</footer>

@yield('scripts')