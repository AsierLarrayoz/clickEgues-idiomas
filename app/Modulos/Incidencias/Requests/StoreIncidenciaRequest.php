<?php

namespace App\Modulos\Incidencias\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIncidenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'titulo'             => 'required|string|max:100',
            'descripcion'        => 'nullable|string|max:1000',
            'categoria_id'       => 'required|exists:incidencia_categorias,id',
            'latitude'           => 'required|numeric',
            'longitude'          => 'required|numeric',
            'detalles_direccion' => 'nullable|string|max:255',
            'fotos'              => 'nullable|array|max:3',
            'fotos.*'            => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ];
    }
}
