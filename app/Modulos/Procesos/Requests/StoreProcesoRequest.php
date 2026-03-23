<?php

namespace App\Modulos\Procesos\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProcesoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'titulo'                 => 'required|array',
            'titulo.es'              => 'required|string|max:255',
            'titulo.eu'              => 'required|string|max:255',
            'descripcion'            => 'nullable|array',
            'fase_actual_id'         => 'required|exists:proceso_fases,id',
            'imagen_destacada'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'fecha_fase_publica'     => 'nullable|date',
            'fecha_fase_registrados' => 'nullable|date|after_or_equal:fecha_fase_publica',
            'fecha_fase_votacion'    => 'nullable|date|after_or_equal:fecha_fase_registrados',
            'fecha_cierre'           => 'nullable|date|after_or_equal:fecha_fase_votacion',
        ];
    }
}
