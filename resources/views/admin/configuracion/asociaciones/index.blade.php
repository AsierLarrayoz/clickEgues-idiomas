@extends('layout.app')

@section('content')

{{-- Page header --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    @role('super-admin')
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Asociaciones') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Asociaciones') }}</li>
            </ol>
        </nav>
    </div>
    @endrole
    @if(auth()->user()->hasRole('super-admin') || auth()->user()->can('gestionar asociaciones'))
        <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center gap-2"
            data-bs-toggle="modal" data-bs-target="#modal_asociacion" onclick="resetForm()">
            <i class="ki-outline ki-plus fs-4"></i> {{ __('Nueva Asociación') }}
        </button>
    @endif
</div>

{{-- Tabla --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 fs-7">
                <thead>
                    <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                        <th class="px-5 py-4">{{ __('Asociación') }}</th>
                        <th class="py-4 d-none d-md-table-cell">{{ __('Contacto') }}</th>
                        <th class="py-4 d-none d-lg-table-cell">{{ __('Responsables') }}</th>
                        <th class="py-4">{{ __('Estado') }}</th>
                        <th class="py-4 px-5 text-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($asociaciones as $asociacion)
                    <tr class="border-bottom border-gray-100">
                        <td class="px-5 py-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-40px flex-shrink-0">
                                    <div class="symbol-label bg-light-primary">
                                        <i class="ki-outline ki-bank fs-4 text-primary"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-bold text-gray-800">{{ $asociacion->nombre }}</div>
                                    <div class="text-muted fs-8">CIF: {{ $asociacion->cif ?? '—' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 d-none d-md-table-cell">
                            <div class="text-muted fs-7">{{ $asociacion->email ?? '—' }}</div>
                            <div class="text-muted fs-7">{{ $asociacion->telefono ?? '—' }}</div>
                        </td>
                        <td class="py-4 d-none d-lg-table-cell">
                            @foreach($asociacion->usuarios as $manager)
                                <span class="badge bg-info bg-opacity-10 text-info fw-semibold me-1">{{ $manager->nombre }} {{ $manager->apellido_uno }} {{ $manager->apellido_dos ?? '' }}</span>
                            @endforeach
                        </td>
                        <td class="py-4">
                            @if($asociacion->is_active)
                                <span class="badge bg-success bg-opacity-10 text-success fw-semibold">{{ __('Activa') }}</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger fw-semibold">{{ __('Inactiva') }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-5 text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <button type="button" class="btn btn-sm btn-light rounded-2"
                                    data-asociacion="{{ json_encode($asociacion) }}"
                                    onclick='editAsociacion(JSON.parse(this.getAttribute("data-asociacion")))'>
                                    <i class="ki-outline ki-pencil fs-6 text-warning"></i>
                                </button>
                                <a href="{{ route('admin.asociaciones.solicitudes', $asociacion->id) }}"
                                    class="btn btn-sm btn-light rounded-2" title="{{ __('Gestionar miembros') }}">
                                    <i class="ki-outline ki-people fs-6 text-info"></i>
                                </a>
                                @if(auth()->user()->hasRole('super-admin') || auth()->user()->can('gestionar asociaciones'))
                                <form action="{{ route('admin.configuracion.asociaciones.destroy', $asociacion->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('{{ __('¿Borrar esta asociación?') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light rounded-2">
                                        <i class="ki-outline ki-trash fs-6 text-danger"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-muted">
                            <i class="ki-outline ki-bank fs-2x d-block mb-3 text-gray-400"></i>
                            {{ __('No hay asociaciones disponibles.') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal --}}
<div class="modal fade" id="modal_asociacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="form_asociacion" action="{{ route('admin.configuracion.asociaciones.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="form_method" value="POST">

                <div class="modal-header border-bottom px-5 py-4">
                    <h5 class="modal-title fw-bold text-gray-900" id="modal_title">{{ __('Nueva Asociación') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body px-5 py-5">
                    <div class="row g-4">

                        <div class="col-8">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Nombre') }}</label>
                            <input type="text" name="nombre" id="input_nombre" class="form-control form-control-solid" required />
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold fs-7">{{ __('CIF') }}</label>
                            <input type="text" name="cif" id="input_cif" class="form-control form-control-solid" />
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold fs-7">{{ __('Descripción') }}</label>
                            <textarea name="descripcion" id="input_descripcion" class="form-control form-control-solid" rows="2"></textarea>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-semibold fs-7">{{ __('Email') }}</label>
                            <input type="email" name="email" id="input_email" class="form-control form-control-solid" />
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-semibold fs-7">{{ __('Teléfono') }}</label>
                            <input type="text" name="telefono" id="input_telefono" class="form-control form-control-solid" />
                        </div>

                        @if(auth()->user()->hasRole('super-admin') || auth()->user()->can('gestionar asociaciones'))
                        <div class="col-12" id="bloque_manager">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Responsable inicial') }}</label>
                            <select name="manager_id" id="input_manager" class="form-select form-select-solid"
                                data-control="select2" data-placeholder="{{ __('Buscar ciudadano...') }}" data-dropdown-parent="#modal_asociacion">
                                <option></option>
                                @foreach($ciudadanos as $c)
                                    <option value="{{ $c->id }}">{{$c->nombre}} {{$c->apellido_uno}} {{ $c->apellido_dos ?? '' }}</option>
                                @endforeach
                            </select>
                            <div class="text-muted fs-8 mt-1">{{ __('Podrá editar la asociación y admitir miembros.') }}</div>
                        </div>
                        @endif

                    </div>
                </div>

                <div class="modal-footer border-top px-5 py-4 justify-content-between">
                    <label class="form-check form-switch form-check-custom form-check-solid">
                        <input class="form-check-input" type="checkbox" name="is_active" id="input_active" value="1" checked />
                        <span class="form-check-label fw-semibold fs-7">{{ __('Activa') }}</span>
                    </label>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light rounded-2" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                        <button type="submit" class="btn btn-primary rounded-2 px-6" id="btn_submit">{{ __('Guardar') }}</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function resetForm() {
        document.getElementById('modal_title').innerText = '{{ __("Nueva Asociación") }}';
        document.getElementById('form_asociacion').action = '{{ route("admin.configuracion.asociaciones.store") }}';
        document.getElementById('form_method').value = 'POST';
        document.getElementById('form_asociacion').reset();
        document.getElementById('btn_submit').innerText = '{{ __("Guardar") }}';

        const bloque = document.getElementById('bloque_manager');
        if (bloque) {
            bloque.classList.remove('d-none');
            document.getElementById('input_manager').setAttribute('required', 'required');
        }
        if ($('#input_manager').length) $('#input_manager').val(null).trigger('change');
    }

    function editAsociacion(a) {
        document.getElementById('modal_title').innerText = '{{ __("Editar Asociación") }}';
        document.getElementById('form_asociacion').action = `/gestion-asociaciones/${a.id}`;
        document.getElementById('form_method').value = 'PUT';
        document.getElementById('input_nombre').value = a.nombre || '';
        document.getElementById('input_cif').value = a.cif || '';
        document.getElementById('input_descripcion').value = a.descripcion || '';
        document.getElementById('input_email').value = a.email || '';
        document.getElementById('input_telefono').value = a.telefono || '';
        document.getElementById('input_active').checked = !!a.is_active;
        document.getElementById('btn_submit').innerText = '{{ __("Actualizar") }}';

        const bloque = document.getElementById('bloque_manager');
        if (bloque) {
            bloque.classList.add('d-none');
            document.getElementById('input_manager').removeAttribute('required');
        }

        new bootstrap.Modal('#modal_asociacion').show();
    }
</script>
@endsection