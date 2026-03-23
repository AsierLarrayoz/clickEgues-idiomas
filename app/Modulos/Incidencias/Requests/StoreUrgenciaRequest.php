<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreUrgenciaRequest extends FormRequest
{
    /**
     * Solo los super-administradores pueden gestionar niveles de urgencia.
     */
    public function authorize(): bool
    {
        return auth()->user()->hasRole('super-admin');
    }

    /**
     * Reglas de validación para los niveles de urgencia (SLA).
     */
    public function rules(): array
    {
        return [
            'nombre'    => 'required|array',
            'nombre.es' => 'required|string|max:255',
            'nombre.eu' => 'required|string|max:255',
            'sla_horas' => 'nullable|integer|min:1',
            'color_hex' => [
                'required',
                'string',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'
            ],
        ];
    }
}
