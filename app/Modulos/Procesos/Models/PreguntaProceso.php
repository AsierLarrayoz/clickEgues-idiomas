<?php

namespace App\Modulos\Procesos\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use Spatie\Translatable\HasTranslations;

class PreguntaProceso extends Model
{
    use Auditable;
    use HasTranslations;
    protected $table = 'preguntas_proceso';
    public $translatable = ['texto_pregunta', 'texto_ayuda'];

    protected $fillable = [
        'proceso_id',
        'texto_pregunta',
        'texto_ayuda',
        'tipo_pregunta_id',
        'options',
        'requerida',
        'orden_visualizacion'
    ];

    protected $casts = [
        'requerida' => 'boolean',
        'options' => 'array', // Magia de Laravel: Convierte el JSON de la BD a un Array de PHP automáticamente
    ];

    // --- RELACIONES ---
    public function proceso()
    {
        return $this->belongsTo(ProcesoParticipacion::class, 'proceso_id');
    }

    public function tipo()
    {
        return $this->belongsTo(TipoPregunta::class, 'tipo_pregunta_id');
    }
}
