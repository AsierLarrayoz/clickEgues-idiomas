<?php

namespace App\Modulos\Incidencias\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEstadoRequest extends FormRequest
{
    /**
     * Solo los super-administradores pueden gestionar estados.
     */
    public function authorize(): bool
    {
        return auth()->user()->hasRole('super-admin');
    }

    /**
     * Reglas de validación para el estado de la incidencia.
     */
    public function rules(): array
    {
        return [
            'nombre'              => 'required|array',
            'nombre.es'           => 'required|string|max:255',
            'nombre.eu'           => 'required|string|max:255',
            'color_hex'           => [
                'required',
                'string',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'
            ],
            'orden_visualizacion' => 'required|integer|min:0',
            'is_initial'          => 'nullable|boolean',
            'is_final'            => 'nullable|boolean',
            'can_be_reopened'     => 'nullable|boolean',
        ];
    }

    /**
     * Preparamos los datos para que los switches de HTML (que envían "1" o nada)
     * se conviertan en booleanos reales antes de validar.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'is_initial'      => $this->has('is_initial'),
            'is_final'        => $this->has('is_final'),
            'can_be_reopened' => $this->has('can_be_reopened'),
        ]);
    }
}
