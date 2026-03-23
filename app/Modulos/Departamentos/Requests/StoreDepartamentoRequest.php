<?php

namespace App\Modulos\Departamentos\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDepartamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'nombre.es'  => 'required|string|max:255|unique:departamentos,nombre->es',
            'nombre.eu'  => 'required|string|max:255',
            'email'      => 'nullable|email|max:255',
            'manager_id' => 'required|exists:users,id',
        ];
    }
}
