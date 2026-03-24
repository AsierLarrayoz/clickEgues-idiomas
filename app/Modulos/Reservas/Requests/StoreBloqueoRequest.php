<?php

namespace App\Modulos\Reservas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBloqueoRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Centralizamos aquí el permiso de super-admin
        return $this->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'espacio_id' => ['nullable', 'exists:espacios,id'],
            'start_at'   => ['required', 'date'],
            'end_at'     => ['required', 'date', 'after_or_equal:start_at'],
            'motivo'     => ['required', 'array'],
        ];
    }
}
