<?php

namespace App\Http\Requests\Reservas;

use Illuminate\Foundation\Http\FormRequest;

class StoreSlotSerieRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Aquí puedes validar si el usuario autenticado pertenece a la asociacion_id
        return true;
    }

    public function rules(): array
    {
        return [
            'espacio_id' => ['required', 'exists:espacios,id'],
            'asociacion_id' => ['required', 'exists:asociaciones,id'],
            'fecha_inicio' => ['required', 'date', 'after_or_equal:today'],
            'fecha_fin' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'dias_semana' => ['required', 'array', 'min:1'],
            'dias_semana.*' => ['integer', 'between:1,7'], // 1=Lunes, 7=Domingo
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'capacidad_max' => ['required', 'integer', 'min:1'],
        ];
    }
}
