<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'           => 'required|string|max:255',
            'apellido_uno'     => 'required|string|max:255',
            'apellido_dos'     => 'nullable|string|max:255',
            'dni'              => 'required|string|unique:users,dni',
            'email'            => 'required|email|unique:users,email',
            'fecha_nacimiento' => 'required|date',
            'password'         => 'required|min:8|confirmed',
        ];
    }
}
