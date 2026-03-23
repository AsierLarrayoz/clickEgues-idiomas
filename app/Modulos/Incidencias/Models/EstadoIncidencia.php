<?php

namespace App\Modulos\Incidencias\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class EstadoIncidencia extends Model
{
    use HasTranslations;
    protected $table = 'estados_incidencias';
    public $translatable = ['nombre'];

    protected $fillable = [
        'nombre',
        'color_hex',
        'is_initial',
        'is_final',
        'can_be_reopened',
        'orden_visualizacion'
    ];

    protected $casts = [
        'is_initial' => 'boolean',
        'is_final' => 'boolean',
        'can_be_reopened' => 'boolean',
    ];

    public function incidencias()
    {
        return $this->hasMany(Incidencia::class, 'estado_id');
    }
}
