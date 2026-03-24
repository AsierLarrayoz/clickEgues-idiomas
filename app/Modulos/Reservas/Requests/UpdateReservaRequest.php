<?php

namespace App\Modulos\Reservas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $reserva = $this->route('reserva');

        return $this->user()->asociaciones()->whereKey($reserva->asociacion_id)->exists();
    }

    public function rules(): array
    {
        return [
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ];
    }
}
