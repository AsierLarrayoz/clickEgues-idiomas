@extends('layout.app')

@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Pantalla de Inicio') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 fs-7">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">{{ __('Panel') }}</a></li>
                <li class="breadcrumb-item active text-gray-500">{{ __('Organizar inicio') }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <form action="{{ route('admin.home.update') }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table align-middle mb-0 fs-7">
                    <thead>
                        <tr class="border-bottom bg-light text-uppercase text-muted fw-bold" style="font-size:11px; letter-spacing:0.5px;">
                            <th class="px-5 py-4" style="width:90px;">{{ __('Orden') }}</th>
                            <th class="py-4">{{ __('Servicio') }}</th>
                            <th class="py-4 d-none d-md-table-cell">{{ __('Descripción') }}</th>
                            <th class="py-4 px-5 text-center">{{ __('Visible') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cajas as $index => $caja)
                        <tr class="border-bottom border-gray-100">
                            <td class="px-5 py-4">
                                <input type="hidden" name="items[{{ $index }}][id]" value="{{ $caja->id }}">
                                <input type="number" name="items[{{ $index }}][orden]"
                                    class="form-control form-control-solid form-control-sm text-center w-70px"
                                    value="{{ $caja->orden }}">
                            </td>
                            <td class="py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="symbol symbol-38px flex-shrink-0">
                                        <div class="symbol-label bg-light-primary">
                                            <i class="{{ $caja->icono }} text-primary fs-4"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-gray-800">{{ $caja->titulo }}</div>
                                        <div class="text-muted fs-8 d-md-none">{{ $caja->descripcion }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 text-muted d-none d-md-table-cell">{{ $caja->descripcion }}</td>
                            <td class="py-4 px-5 text-center">
                                <div class="form-check form-check-custom form-check-solid form-switch justify-content-center">
                                    <input class="form-check-input h-25px w-45px" type="checkbox"
                                        name="items[{{ $index }}][is_active]"
                                        value="1" {{ $caja->is_active ? 'checked' : '' }}>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end px-5 py-4 border-top">
                <button type="submit" class="btn btn-primary rounded-pill px-8">
                    {{ __('Guardar Cambios') }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection