<?php

namespace App\Modulos\Reservas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEspacioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'nombre.es'      => 'required|string|max:255',
            'nombre.eu'      => 'required|string|max:255',
            'descripcion.es' => 'nullable|string',
            'descripcion.eu' => 'nullable|string',
            'asociacion_id'  => 'nullable|exists:asociaciones,id',
            'is_active'      => 'nullable|boolean',
        ];
    }
}
