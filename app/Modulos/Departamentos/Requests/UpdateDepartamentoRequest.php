<?php

namespace App\Modulos\Departamentos\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = auth()->user();
        $departamento = $this->route('departamento');

        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Comprobación manual sin scope
        return $departamento->responsables()->where('user_id', $user->id)->exists();
    }

    public function rules(): array
    {
        $departamento = $this->route('departamento');
        $id = $departamento ? $departamento->id : '';

        return [
            'nombre.es' => 'required|string|max:255|unique:departamentos,nombre->es,' . $id,
            'nombre.eu' => 'required|string|max:255',
            'email'     => 'nullable|email|max:255',
        ];
    }
}
