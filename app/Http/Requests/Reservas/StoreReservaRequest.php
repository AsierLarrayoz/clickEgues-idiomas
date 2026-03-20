<?php

namespace App\Http\Requests\Reservas;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Asumimos que el middleware 'auth' ya protege la ruta
    }

    public function rules(): array
    {
        return [
            'slots_espacio_id' => [
                'required',
                'exists:slots_espacio,id'
            ],
            // Si el usuario reserva en nombre de su asociación, manda este ID
            'reserved_as_association_id' => [
                'nullable',
                'exists:asociaciones,id'
            ],
            // Cantidad de plazas que quiere reservar (por defecto 1, pero podrían ser más si lo permites)
            'plazas' => ['required', 'integer', 'min:1'],
        ];
    }
}
