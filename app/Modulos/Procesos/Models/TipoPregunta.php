<?php

namespace App\Modulos\Procesos\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use Spatie\Translatable\HasTranslations;

class TipoPregunta extends Model
{
    use Auditable;
    use HasTranslations;

    protected $table = 'tipos_pregunta';
    public $translatable = ['nombre'];
    protected $fillable = ['codigo', 'nombre', 'requires_options'];

    protected $casts = [
        'requires_options' => 'boolean',
    ];

    public function preguntas()
    {
        return $this->hasMany(PreguntaProceso::class, 'tipo_pregunta_id');
    }
}
