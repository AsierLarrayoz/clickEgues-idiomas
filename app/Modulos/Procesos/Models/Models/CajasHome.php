<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations; // Para el bilingüismo (JSON)
use App\Traits\Auditable; // Para el registro de auditoría automática

class CajasHome extends Model
{
    use HasTranslations, Auditable;

    /**
     * Forzamos el nombre de la tabla en español para evitar el plural automático "cajas_homes"
     */
    protected $table = 'cajas_home';

    /**
     * Campos que se pueden rellenar masivamente.
     */
    protected $fillable = [
        'slug',
        'titulo',
        'descripcion',
        'icono',
        'ruta_url',
        'orden',
        'is_active',
    ];

    /**
     * Definimos qué campos son traducibles (se guardan como JSON en la BD).
     * Laravel mostrará el idioma según App::getLocale().
     */
    public $translatable = [
        'titulo',
        'descripcion'
    ];

    /**
     * Conversión automática de tipos de datos.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'orden' => 'integer',
    ];

    /**
     * SCOPE: Permite obtener solo las cajas activas y ordenadas.
     * Uso: CajasHome::visibles()->get();
     */
    public function scopeVisibles($query)
    {
        return $query->where('is_active', true)->orderBy('orden', 'asc');
    }
}
