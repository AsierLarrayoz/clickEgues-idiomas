@extends('layout.app')

@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Departamentos') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Departamentos') }}</li>
            </ol>
        </nav>
    </div>
    @if(auth()->user()->hasRole('super-admin'))
        <button type="button" class="btn btn-primary rounded-pill d-flex align-items-center gap-2" onclick="prepareCreate()">
            <i class="ki-outline ki-plus fs-4"></i> {{ __('Nuevo Departamento') }}
        </button>
    @endif
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 fs-7">
                <thead>
                    <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                        <th class="px-5 py-4">{{ __('Departamento') }}</th>
                        <th class="py-4 d-none d-md-table-cell">{{ __('Email') }}</th>
                        <th class="py-4 d-none d-lg-table-cell">{{ __('Responsables') }}</th>
                        <th class="py-4 px-5 text-end">{{ __('Acciones') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departamentos as $depto)
                    <tr class="border-bottom border-gray-100">
                        <td class="px-5 py-4">
                            <div class="fw-bold text-gray-800">{{ $depto->getTranslation('nombre', app()->getLocale()) }}</div>
                        </td>
                        <td class="py-4 text-muted d-none d-md-table-cell">{{ $depto->email ?? '—' }}</td>
                        <td class="py-4 d-none d-lg-table-cell">
                            @foreach($depto->responsables as $resp)
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold me-1">{{ $resp->nombre }}</span>
                            @endforeach
                        </td>
                        <td class="py-4 px-5 text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <button class="btn btn-sm btn-light rounded-2 d-flex align-items-center gap-1"
                                    onclick="viewTeam({{ $depto }}, {{ $depto->trabajadores }})" title="{{ __('Gestionar equipo') }}">
                                    <i class="ki-outline ki-people fs-6 text-info"></i>
                                    <span class="d-none d-md-inline text-muted fs-8">{{ __('Equipo') }}</span>
                                </button>
                                <button class="btn btn-sm btn-light rounded-2" onclick="editDepto({{ $depto }})" title="{{ __('Editar') }}">
                                    <i class="ki-outline ki-pencil fs-6 text-warning"></i>
                                </button>
                                @if(auth()->user()->hasRole('super-admin'))
                                <form action="{{ route('admin.configuracion.departamentos.destroy', $depto->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('{{ __('¿Borrar este departamento?') }}')">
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
                        <td colspan="4" class="text-center py-12 text-muted">
                            <i class="ki-outline ki-information fs-2x d-block mb-3 text-gray-400"></i>
                            {{ __('No hay departamentos creados todavía.') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('admin.configuracion.departamentos.modales.modal_nuevo_departamento')
@include('admin.configuracion.departamentos.modales.modal_editar_departamento')
@include('admin.configuracion.departamentos.modales.modal_nuevo_trabajador')

@endsection

@section('scripts')
<script>
    const locale = '{{ app()->getLocale() }}';

    function prepareCreate() {
        document.getElementById('form_nuevo_departamento').action = "{{ route('admin.configuracion.departamentos.store') }}";
        document.getElementById('form_nuevo_departamento').reset();
        new bootstrap.Modal('#modal_nuevo_departamento').show();
    }

    function editDepto(depto) {
        document.getElementById('form_editar_departamento').action = `/admin/configuracion/departamentos/${depto.id}`;

        Object.entries(depto.nombre).forEach(([codigo, valor]) => {
            const input = document.getElementById(`edit_nombre_${codigo}`);
            if (input) input.value = valor;
        });

        document.getElementById('edit_depto_email').value = depto.email ?? '';

        actualizarBadgesIdioma(depto.nombre);

        new bootstrap.Modal('#modal_editar_departamento').show();
    }

    function actualizarBadgesIdioma(traducciones) {
        const textoReferencia = Object.values(traducciones).find(t => t && t.trim() !== '') ?? '';

        Object.entries(traducciones).forEach(([lang, valor]) => {
            const badge = document.querySelector(`[data-tab-lang="${lang}"]`);
            const aviso = document.getElementById(`aviso_ref_${lang}`);
            const input = document.getElementById(`edit_nombre_${lang}`);
            const falta = !valor || valor.trim() === '';

            badge?.classList.toggle('d-none', !falta);

            if (falta && textoReferencia) {
                input?.setAttribute('placeholder', textoReferencia);
                aviso?.classList.remove('d-none');
            } else {
                input?.setAttribute('placeholder', input?.dataset.placeholder ?? '');
                aviso?.classList.add('d-none');
            }
        });

        document.querySelectorAll('#modal_editar_departamento [data-bs-toggle="tooltip"]').forEach(el => {
            bootstrap.Tooltip.getOrCreateInstance(el);
        });
    }

    function viewTeam(depto, trabajadores) {
        document.getElementById('equipo_titulo').innerText = depto.nombre[locale] ?? Object.values(depto.nombre)[0];
        document.getElementById('form_add_trabajador').action = `/admin/configuracion/departamentos/${depto.id}/anadir-trabajador`;

        const rows = trabajadores.length
            ? trabajadores.map(t => `
                <tr>
                    <td class="py-3">
                        <div class="fw-semibold text-gray-800">${t.nombre} ${t.apellido_uno || ''}</div>
                    </td>
                    <td class="py-3">
                        <span class="badge ${t.pivot.is_manager ? 'bg-primary bg-opacity-10 text-primary' : 'bg-info bg-opacity-10 text-info'} fw-semibold">
                            ${t.pivot.is_manager ? '{{ __('Responsable') }}' : '{{ __('Trabajador') }}'}
                        </span>
                    </td>
                    <td class="py-3 text-end">
                        <form action="/departamentos/${depto.id}/remove-member/${t.id}" method="POST" class="d-inline">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="btn btn-sm btn-light rounded-2">
                                <i class="ki-outline ki-cross fs-6 text-danger"></i>
                            </button>
                        </form>
                    </td>
                </tr>`)
            .join('')
            : `<tr><td colspan="3" class="text-center py-6 text-muted fs-7">{{ __('Sin miembros en el equipo') }}</td></tr>`;

        document.getElementById('lista_equipo_body').innerHTML = rows;
        new bootstrap.Modal('#modal_nuevo_trabajador').show();
    }
</script>
@endsection