@extends('layout.app') {{-- Cambia esto si tienes un layout público distinto al del panel --}}

@section('content')
<div class="container-xxl py-10">
    
    {{-- Botón de volver (Opcional pero recomendado) --}}
    <div class="mb-8">
        <a href="javascript:history.back()" class="btn btn-light rounded-pill d-flex align-items-center gap-2 w-100px">
            <i class="ki-outline ki-arrow-left fs-4"></i> {{ __('Volver') }}
        </a>
    </div>

    {{-- El "Folio" con el texto --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-10 p-lg-15">
            
            {{-- Título Dinámico --}}
            <h1 class="fw-bold text-gray-900 mb-8 fs-2x text-center text-sm-start">
                {{ $texto->getTranslation('titulo', app()->getLocale()) }}
            </h1>
            
            {{-- Separador --}}
            <div class="separator separator-dashed mb-9"></div>
            
            {{-- Contenido Dinámico --}}
            <div class="prose max-w-none text-gray-700 fs-5 lh-lg">
                {!! $texto->getTranslation('contenido', app()->getLocale()) !!}
            </div>
            
            {{-- Fecha de actualización (Da mucha confianza legal) --}}
            <div class="mt-15 text-end text-muted fs-7">
                {{ __('Documento actualizado por última vez el:') }} {{ $texto->updated_at->format('d/m/Y') }}
            </div>
            
        </div>
    </div>
</div>
@endsection