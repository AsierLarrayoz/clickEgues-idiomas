<?php

namespace App\Modulos\Procesos\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|array',
            'nombre.es' => 'required|string|max:255',
            'nombre.eu' => 'required|string|max:255',
            'departamento_id' => 'required|exists:departamentos,id',
            'urgency_level_id' => 'required|exists:niveles_urgencia,id',
            'is_active' => 'nullable|boolean'
        ];
    }
}
