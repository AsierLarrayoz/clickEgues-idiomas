<?php

namespace App\Modulos\Asociaciones\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAsociacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = auth()->user();
        $asociacion = $this->route('asociacion'); // Route Model Binding

        if ($user->hasRole('super-admin') || $user->can('gestionar asociaciones')) {
            return true;
        }

        return $user->asociacionesAdministradas->contains($asociacion->id);
    }

    public function rules(): array
    {
        $asociacion = $this->route('asociacion');

        $asociacionId = $asociacion ? $asociacion->id : '';

        return [
            'nombre'      => 'required|string|max:255|unique:asociaciones,nombre,' . $asociacionId,
            'cif'         => 'nullable|string|max:50|unique:asociaciones,cif,' . $asociacionId,
            'descripcion' => 'nullable|string',
            'email'       => 'nullable|email|max:255',
            'telefono'    => 'nullable|string|max:20',
            'is_active'   => 'nullable|boolean',
        ];
    }
}
