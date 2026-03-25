<?php

namespace App\Modulos\Reservas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $espacio = $this->route('espacio');

        if (!$espacio->is_active) {
            return false;
        }

        // Verifica si el usuario pertenece a la asociación para la que intenta reservar
        return $this->user()->asociaciones()->where('asociaciones.id', $this->asociacion_id)->exists();
    }

    public function rules(): array
    {
        return [
            'asociacion_id' => ['required', 'integer'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'observaciones' => ['nullable', 'string', 'max:500'],
            'acepta_normativa' => 'accepted',
            'observaciones' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'end_at.after' => 'La hora de fin debe ser posterior a la de inicio.',
            'acepta_normativa.accepted' => 'Es obligatorio leer y aceptar las instrucciones de reserva antes de continuar.',
        ];
    }
}
