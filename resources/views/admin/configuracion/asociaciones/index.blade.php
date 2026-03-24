@extends('layout.app')

@section('content')

{{-- Cabecera Responsiva --}}
<div class="d-flex flex-column flex-sm-row flex-wrap align-items-start align-items-sm-center justify-content-between gap-3 mb-7">
    <div>
        @role('super-admin')
            <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Asociaciones') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 fs-7">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                    <li class="breadcrumb-item active text-gray-500">{{ __('Asociaciones') }}</li>
                </ol>
            </nav>
        @endrole
    </div>
    
    @if(auth()->user()->hasRole('super-admin') || auth()->user()->can('gestionar asociaciones'))
        <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto"
            data-bs-toggle="modal" data-bs-target="#modal_asociacion" onclick="resetForm()">
            <i class="ki-outline ki-plus fs-4"></i> {{ __('Nueva Asociación') }}
        </button>
    @endif
</div>

{{-- Tabla de Asociaciones --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed mb-0 fs-7">
                <thead>
                    <tr class="text-start bg-light text-uppercase text-muted fw-bold fs-8 tracking-wider">
                        <th class="ps-5 py-4 min-w-150px rounded-start">{{ __('Asociación') }}</th>
                        <th class="py-4 d-none d-md-table-cell min-w-150px">{{ __('Contacto') }}</th>
                        <th class="py-4 d-none d-lg-table-cell min-w-150px">{{ __('Responsables') }}</th>
                        <th class="py-4 min-w-80px">{{ __('Estado') }}</th>
                        <th class="py-4 pe-5 text-end min-w-100px rounded-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-semibold">
                    @forelse($asociaciones as $asociacion)
                    <tr>
                        <td class="ps-5 py-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-35px symbol-circle flex-shrink-0 d-none d-sm-flex">
                                    <div class="symbol-label bg-light-primary text-primary">
                                        <i class="ki-outline ki-bank fs-4 text-primary"></i>
                                    </div>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-gray-800 fs-6">{{ $asociacion->nombre }}</span>
                                    <span class="text-muted fs-8">CIF: {{ $asociacion->cif ?? '—' }}</span>
                                    {{-- Email y Teléfono solo visibles en móvil aquí abajo --}}
                                    <div class="d-md-none mt-1 fs-8 text-muted">
                                        <div class="text-truncate" style="max-width: 150px;">{{ $asociacion->email }}</div>
                                        <div>{{ $asociacion->telefono }}</div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        <td class="py-4 d-none d-md-table-cell">
                            <div class="d-flex flex-column fs-7">
                                <span class="text-gray-700">{{ $asociacion->email ?? '—' }}</span>
                                <span class="text-muted">{{ $asociacion->telefono ?? '—' }}</span>
                            </div>
                        </td>
                        
                        <td class="py-4 d-none d-lg-table-cell">
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($asociacion->usuarios as $manager)
                                    <span class="badge badge-light-info fw-bold fs-8 px-2 py-1">
                                        {{ $manager->nombre }} {{ substr($manager->apellido_uno, 0, 1) }}.
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        
                        <td class="py-4">
                            <span class="badge {{ $asociacion->is_active ? 'badge-light-success' : 'badge-light-danger' }} fw-bold fs-8">
                                {{ $asociacion->is_active ? __('Activa') : __('Inactiva') }}
                            </span>
                        </td>
                        
                        <td class="py-4 pe-5 text-end">
                            <div class="d-flex justify-content-end gap-1 flex-nowrap">
                                <button type="button" class="btn btn-icon btn-sm btn-light rounded-2 d-inline-flex align-items-center justify-content-center"
                                    data-asociacion="{{ json_encode($asociacion) }}"
                                    onclick='editAsociacion(JSON.parse(this.getAttribute("data-asociacion")))'
                                    style="min-width: 32px; height: 32px;">
                                    <i class="ki-outline ki-pencil fs-6 text-warning m-0"></i>
                                </button>
                                
                                <a href="{{ route('admin.asociaciones.solicitudes', $asociacion->id) }}"
                                    class="btn btn-icon btn-sm btn-light rounded-2 d-inline-flex align-items-center justify-content-center" 
                                    title="{{ __('Miembros') }}" style="min-width: 32px; height: 32px;">
                                    <i class="ki-outline ki-people fs-6 text-info m-0"></i>
                                </a>
                                
                                @if(auth()->user()->hasRole('super-admin') || auth()->user()->can('gestionar asociaciones'))
                                    <form action="{{ route('admin.configuracion.asociaciones.destroy', $asociacion->id) }}" method="POST" class="m-0"
                                        onsubmit="return confirm('{{ __('¿Borrar esta asociación?') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-sm btn-light rounded-2 d-inline-flex align-items-center justify-content-center" style="min-width: 32px; height: 32px;">
                                            <i class="ki-outline ki-trash fs-6 text-danger m-0"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-muted">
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

{{-- Modal Único (Crear/Editar) --}}
<div class="modal fade" id="modal_asociacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"> {{-- Cambiado a lg para mejor visualización en tablets --}}
        <div class="modal-content border-0 shadow rounded-4">
            <form id="form_asociacion" action="{{ route('admin.configuracion.asociaciones.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="form_method" value="POST">

                <div class="modal-header border-bottom px-5 py-4">
                    <h5 class="modal-title fw-bold text-gray-900" id="modal_title">{{ __('Nueva Asociación') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body px-5 py-5">
                    <div class="row g-4 text-start">
                        <div class="col-12 col-sm-8">
                            <label class="form-label fw-semibold fs-7 required">{{ __('Nombre') }}</label>
                            <input type="text" name="nombre" id="input_nombre" class="form-control form-control-solid" required />
                        </div>
                        <div class="col-12 col-sm-4">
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
                                    <option value="{{ $c->id }}">{{$c->nombre}} {{$c->apellido_uno}}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="modal-footer border-top px-5 py-4 d-flex flex-column flex-sm-row justify-content-between gap-3">
                    <label class="form-check form-switch form-check-custom form-check-solid align-self-start">
                        <input class="form-check-input" type="checkbox" name="is_active" id="input_active" value="1" checked />
                        <span class="form-check-label fw-semibold fs-7">{{ __('Activa') }}</span>
                    </label>
                    <div class="d-flex gap-2 w-100 w-sm-auto justify-content-end">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">{{ __('Cancelar') }}</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-6" id="btn_submit">{{ __('Guardar') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Tu lógica de JavaScript se mantiene intacta, ¡funciona perfecto! --}}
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