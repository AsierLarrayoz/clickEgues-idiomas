<?php

namespace App\Modulos\Procesos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;
use Spatie\Translatable\HasTranslations;

class ProcesoParticipacion extends Model
{
    use Auditable;
    use SoftDeletes;
    use HasTranslations;

    protected $table = 'procesos_participacion';
    public $translatable = ['titulo', 'descripcion'];

    protected $fillable = [
        'titulo',
        'descripcion',
        'imagen_destacada',
        'fase_actual_id',
        'fecha_fase_publica',
        'fecha_fase_registrados',
        'fecha_fase_votacion',
        'fecha_cierre',
        'permite_propuestas_ciudadanas',
    ];

    protected $casts = [
        'fecha_fase_publica' => 'datetime',
        'fecha_fase_registrados' => 'datetime',
        'fecha_fase_votacion' => 'datetime',
        'fecha_cierre' => 'datetime',
        'permite_propuestas_ciudadanas' => 'boolean',
    ];

    // --- RELACIONES ---
    public function faseActual()
    {
        return $this->belongsTo(ProcesoFase::class, 'fase_actual_id');
    }

    public function preguntas()
    {
        return $this->hasMany(PreguntaProceso::class, 'proceso_id')->orderBy('orden_visualizacion');
    }

    public function participantes()
    {
        return $this->hasMany(ParticipanteProceso::class, 'proceso_id');
    }

    public function votos()
    {
        return $this->hasMany(VotoProceso::class, 'proceso_id');
    }
    public function opciones()
    {
        return $this->hasMany(OpcionProceso::class, 'proceso_id');
    }
}
