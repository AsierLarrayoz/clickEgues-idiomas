<?php

namespace App\Http\Requests\Participacion;

use Illuminate\Foundation\Http\FormRequest;

class StorePropuestaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->proceso->faseActual->codigo ?? '', ['registrados']);
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:3000',
            'video_url' => 'nullable|url|max:255',
            'imagen' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'documento' => 'nullable|mimes:pdf|max:5120',
            'permite_propuestas_ciudadanas' => 'nullable|boolean'
        ];
    }
}
