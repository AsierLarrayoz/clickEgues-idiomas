@extends('layout.app')
@section('styles')
<style>
    @media (max-width: 767.98px) {
        #tabla_traducciones thead { display: none; }

        #tabla_traducciones tbody tr {
            display: block;
            border: 1px solid #eff2f5;
            border-radius: 15px; /* Un poco más redondeado queda más moderno */
            margin-bottom: 2rem;
            padding: 1.25rem;
            background-color: #ffffff;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.05);
        }

        #tabla_traducciones tbody td {
            display: block;
            width: 100% !important;
            padding: 0.75rem 0 !important;
            text-align: left !important;
            border: none !important;
        }

        /* Etiquetas dinámicas para el móvil */
        #tabla_traducciones td:nth-of-type(1):before { content: "{{ __('UBICACIÓN') }}"; font-weight: 800; display: block; margin-bottom: 6px; font-size: 0.65rem; color: #a1a5b7; letter-spacing: 0.5px; }
        #tabla_traducciones td:nth-of-type(2):before { content: "{{ __('TEXTO ORIGINAL') }}"; font-weight: 800; display: block; margin-bottom: 6px; font-size: 0.65rem; color: #a1a5b7; letter-spacing: 0.5px; }
        #tabla_traducciones td:nth-of-type(3):before { content: "{{ __('TU TRADUCCIÓN') }}"; font-weight: 800; display: block; margin-bottom: 6px; font-size: 0.65rem; color: #a1a5b7; letter-spacing: 0.5px; }
        
        #tabla_traducciones td:last-child {
            border-top: 1px dashed #eff2f5 !important;
            margin-top: 10px;
            padding-top: 15px !important;
            display: flex;
            justify-content: flex-end;
        }

        /* Hacemos los inputs un pelín más grandes para dedos grandes */
        .form-control-solid {
            font-size: 1rem !important;
        }
    }
</style>
@endsection

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-7">
    <div>
        <h1 class="fw-bold text-gray-900 mb-1 fs-2">{{ __('Centro de Traducciones') }}</h1>
        <div class="text-muted fw-semibold fs-7">{{ __('Completa los textos que faltan en cualquier idioma de la plataforma.') }}</div>
    </div>
    <span class="badge badge-light-danger fw-bold fs-6 px-4 py-2">
        {{ $pendientes->count() }} {{ __('pendientes') }}
    </span>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="tabla_traducciones">
                <thead>
                    <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0 bg-light">
                        <th class="ps-5 w-200px">{{ __('Contexto') }}</th>
                        <th class="w-300px">{{ __('Texto Original') }}</th>
                        <th class="min-w-300px">{{ __('Escribe la Traducción') }}</th>
                        <th class="text-end pe-5 w-100px">{{ __('Acción') }}</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-semibold">
                    @forelse($pendientes as $item)
                        <tr id="row_{{ $item['id_html'] }}">
                            <td class="ps-5">
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge badge-light-primary w-fit-content">{{ $item['modulo'] }}</span>
                                    <span class="text-muted fs-8">{{ __('Campo:') }} <strong class="text-gray-700">{{ $item['campo'] }}</strong></span>
                                </div>
                            </td>
                            {{-- Dentro de tu @foreach en la tabla --}}
                            <td>
                                <div class="mb-1">
                                    <span class="badge badge-secondary fs-9">{{ $item['idioma_origen'] }}</span>
                                </div>
                                <div class="text-gray-800 text-wrap fw-bold fs-6">
                                    {{ $item['texto_origen'] }}
                                </div>
                            </td>
                            <td>
                                <div class="mb-1">
                                    <span class="badge badge-danger fs-9">{{ __('Falta ') }} {{ $item['idioma_falta'] }}</span>
                                </div>
                                @if(strlen($item['texto_origen']) > 60)
                                    <textarea id="input_{{ $item['id_html'] }}" class="form-control form-control-solid border-danger border-dashed min-h-80px" rows="3" placeholder="{{ __('Escribe aquí...') }}"></textarea>
                                @else
                                    <input type="text" id="input_{{ $item['id_html'] }}" class="form-control form-control-solid border-danger border-dashed h-45px" placeholder="{{ __('Escribe aquí...') }}" />
                                @endif
                            </td>
                            <td class="text-end pe-5">
                                {{-- Fíjate que le pasamos el 'idioma_falta_cod' a la función --}}
                                <button type="button" class="btn btn-sm btn-light-success btn-icon rounded-2" 
                                    onclick="guardarTraduccion('{{ $item['id_html'] }}', '{{ addslashes($item['modelo_clase']) }}', {{ $item['modelo_id'] }}, '{{ strtolower($item['campo']) }}', '{{ $item['idioma_falta_cod'] }}')" 
                                    title="{{ __('Guardar') }}">
                                    <i class="ki-outline ki-check fs-2"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-12">
                                <i class="ki-outline ki-check-circle fs-3x text-success mb-3 d-block"></i>
                                <span class="text-gray-800 fw-bold fs-5">{{ __('¡Base de datos perfecta!') }}</span>
                                <div class="text-muted mt-1">{{ __('No hay ningún campo a medias en toda la plataforma.') }}</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Ahora recibimos el parámetro extra 'idiomaDestino'
    function guardarTraduccion(idHtml, modeloClase, modeloId, campo, idiomaDestino) {
        const inputEl = document.getElementById(`input_${idHtml}`);
        const valorTraduccion = inputEl.value.trim();

        if (valorTraduccion === '') {
            Swal.fire({ icon: 'warning', title: 'Atención', text: 'Escribe algo antes de guardar.', confirmButtonText: 'Ok' });
            return;
        }

        const btn = document.querySelector(`#row_${idHtml} button`);
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        btn.disabled = true;

        fetch('{{ route("admin.traducciones.guardar") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                modelo_clase: modeloClase,
                modelo_id: modeloId,
                campo: campo,
                idioma: idiomaDestino, // <-- Le decimos en qué idioma lo estamos guardando
                traduccion: valorTraduccion
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const row = document.getElementById(`row_${idHtml}`);
                row.style.transition = 'all 0.4s ease';
                row.style.opacity = '0';
                row.style.transform = 'translateX(20px)';
                setTimeout(() => {
                    row.remove();
                    // Si no quedan filas (solo queda una que es text-center), recargamos
                    if(document.querySelectorAll('#tabla_traducciones tbody tr').length === 0) {
                        location.reload();
                    }
                }, 400);
            } else {
                throw new Error(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo guardar la traducción.', confirmButtonText: 'Ok' });
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        });
    }
</script>
@endsection