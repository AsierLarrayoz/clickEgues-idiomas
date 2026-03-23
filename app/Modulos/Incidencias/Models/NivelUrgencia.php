<?php

namespace App\Modulos\Incidencias\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class NivelUrgencia extends Model
{
    use HasTranslations;
    protected $table = 'niveles_urgencia';
    public $translatable = ['nombre'];

    protected $fillable = ['codigo', 'nombre', 'sla_horas', 'color_hex'];

    public function categorias()
    {
        return $this->hasMany(IncidenciaCategoria::class, 'urgency_level_id');
    }
}
