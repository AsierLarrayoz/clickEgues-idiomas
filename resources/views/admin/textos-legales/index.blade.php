@extends('layout.app')

@section('content')
{{-- CABECERA --}}
<div class="mb-8 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-4">
    <div>
        <h1 class="fw-bold text-gray-900 mb-2 fs-1">{{ __('Textos Legales') }}</h1>
        <div class="text-muted fw-semibold fs-6">
            {{ __('Gestiona las políticas, normativas y avisos legales de la plataforma.') }}
        </div>
    </div>
    
    {{-- Botón Crear Nuevo (Te llevará a una vista con un editor de texto) 
    <button type="button" data-bs-toggle="modal" data-bs-target="#modal_crear_texto" class="btn btn-primary rounded-pill fw-bold text-nowrap d-flex align-items-center gap-2 align-self-start align-self-sm-auto">
        <i class="ki-outline ki-plus fs-3"></i> 
        <span>{{ __('Nuevo Texto') }}</span>
    </button>--}}
</div>

{{-- CONTENEDOR DE TARJETAS AMPLIABLES (ACORDEÓN) --}}
<div class="row g-6">
    <div class="col-12">
        <div class="accordion accordion-icon-toggle" id="acordeon_textos_legales">
            
            @forelse($textos as $texto)
                {{-- Tarjeta de cada texto --}}
                <div class="accordion-item mb-5 border-0 shadow-sm rounded-4 overflow-hidden">
                    
                    {{-- HEADER: Título (Clickable) + Botones (Acciones) --}}
                    <div class="accordion-header d-flex flex-nowrap align-items-center bg-white p-4 p-sm-6" id="header_{{ $texto->id }}">
                        
                        {{-- Botón invisible que ocupa el espacio para expandir/colapsar --}}
                        <button class="accordion-button fs-4 fw-bold bg-transparent shadow-none p-0 collapsed flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{{ $texto->id }}" aria-expanded="false" aria-controls="collapse_{{ $texto->id }}" style="min-width: 0;">
                            
                            {{-- En móvil apilamos (flex-column), en PC lo ponemos en fila (flex-sm-row) --}}
                            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-2 gap-sm-4 w-100 pe-5">
                                
                                {{-- Título e Icono --}}
                                <div class="d-flex align-items-center">
                                    <i class="ki-outline ki-document text-primary fs-1 me-2 flex-shrink-0"></i>
                                    <span class="text-truncate text-gray-800">{{ $texto->getTranslation('titulo', app()->getLocale()) }}</span>
                                </div>
                                
                                {{-- Etiquetas (Badges) --}}
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-1 mt-sm-0">
                                    <span class="badge badge-light-secondary fw-bold px-2 py-1 fs-9 text-lowercase text-truncate" style="max-width: 140px;">/{{ $texto->slug }}</span>
                                </div>

                            </div>
                        </button>

                        {{-- Botones de Acción (Fijos a la derecha) --}}
                        <div class="d-flex justify-content-end gap-1 gap-sm-2 ms-2 position-relative flex-shrink-0" style="z-index: 2;">
                            <button type="button" data-bs-toggle="modal" data-bs-target="#modal_editar_texto_{{ $texto->id }}" class="btn btn-icon btn-light-primary btn-sm rounded-circle" title="{{ __('Editar') }}" style="height: 32px; width: 32px;">
                                <i class="ki-outline ki-pencil fs-5 m-0"></i>
                            </button>
                            
                            {{--<form action="{{route('admin.configuracion.textos-legales.destroy', $texto)}}" method="POST" onsubmit="return confirm('{{ __('¿Estás seguro de borrar este texto legal? Esta acción no se puede deshacer.') }}');" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-light-danger btn-sm rounded-circle" title="{{ __('Borrar') }}" style="height: 32px; width: 32px;">
                                    <i class="ki-outline ki-trash fs-5 m-0"></i>
                                </button>
                            </form>--}}
                            
                        </div>
                    </div>

                    {{-- BODY: Contenido del texto (El HTML largo) --}}
                    <div id="collapse_{{ $texto->id }}" class="accordion-collapse collapse" aria-labelledby="header_{{ $texto->id }}" data-bs-parent="#acordeon_textos_legales">
                        <div class="accordion-body bg-light border-top border-gray-200 px-6 py-8">
                            <div class="prose max-w-none text-gray-700 fs-6">
                                {{-- ATENCIÓN: Usamos {!! !!} para renderizar el HTML real sin escapar --}}
                                {!! $texto->getTranslation('contenido', app()->getLocale()) !!}
                            </div>
                            
                            <div class="text-end mt-6">
                                <span class="text-muted fs-8">{{ __('Última actualización:') }} {{ $texto->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                    
                </div>
            @empty
                {{-- ESTADO VACÍO --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-10">
                        <i class="ki-outline ki-document text-muted fs-4x mb-4 d-block"></i>
                        <h3 class="text-gray-900 fw-bold fs-3 mb-2">{{ __('Sin textos legales') }}</h3>
                        <p class="text-muted fs-6 mb-6">{{ __('Aún no has redactado ninguna política ni aviso legal.') }}</p>
                        {{--<button type="button" data-bs-toggle="modal" data-bs-target="#modal_crear_texto" class="btn btn-primary rounded-pill fw-bold text-nowrap d-flex align-items-center gap-2 align-self-start align-self-sm-auto">
                            <i class="ki-outline ki-plus fs-3"></i> 
                            <span>{{ __('Nuevo Texto') }}</span>
                        </button>--}}
                    </div>
                </div>
            @endforelse
            
        </div>
    </div>
</div>
@include('admin.textos-legales.modales.nuevo_texto')
@foreach($textos as $texto)
    @include('admin.textos-legales.modales.editar_texto', ['texto' => $texto])
@endforeach
@endsection