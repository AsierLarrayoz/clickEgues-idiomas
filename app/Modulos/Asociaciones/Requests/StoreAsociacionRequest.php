<?php

namespace App\Modulos\Asociaciones\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAsociacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Solo el super-admin puede crear asociaciones desde cero
        return auth()->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'nombre'      => 'required|string|max:255|unique:asociaciones,nombre',
            'cif'         => 'nullable|string|max:50|unique:asociaciones,cif',
            'descripcion' => 'nullable|string',
            'email'       => 'nullable|email|max:255',
            'telefono'    => 'nullable|string|max:20',
            'manager_id'  => 'required|exists:users,id',
            'is_active'   => 'nullable|boolean',
        ];
    }
}
