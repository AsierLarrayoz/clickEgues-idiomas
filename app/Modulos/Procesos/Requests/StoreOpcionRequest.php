<?php

namespace App\Modulos\Procesos\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOpcionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'titulo'         => 'required|array',
            'titulo.es'      => 'required|string|max:255',
            'descripcion'    => 'required|array',
            'descripcion.es' => 'required|string',
            'estado'         => 'required|in:borrador,oficial,propuesta_ciudadana,finalista,descartada',
            'imagen'         => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'video_url'      => 'nullable|url|max:255',
            'documento'      => 'nullable|mimes:pdf|max:5120',
        ];
    }
}
