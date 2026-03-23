<?php

namespace App\Modulos\Zonas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreZonaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        return [
            'nombre'       => 'required|array',
            'nombre.es'    => 'required|string|max:255',
            'nombre.eu'    => 'required|string|max:255',
            'color_hex' => [
                'required',
                'string',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'
            ],
            'poligono_wkt' => 'required|string',
            'is_active'    => 'nullable|boolean'
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_active' => $this->has('is_active'),
        ]);
    }
}
