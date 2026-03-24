<?php

namespace App\Modulos\Reservas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEspacioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'array'],
            'descripcion' => ['nullable', 'array'],
            'duracion_slot_minutos' => ['required', 'integer', 'min:5'],
            'max_slots_reserva' => ['required', 'integer', 'min:1'],
            'antelacion_minima_horas' => ['required', 'integer', 'min:0'],
            'dias_visibles_futuro' => ['required', 'integer', 'min:1'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }
}
