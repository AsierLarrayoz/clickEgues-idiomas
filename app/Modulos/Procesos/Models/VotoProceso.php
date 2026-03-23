<?php

namespace App\Modulos\Procesos\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class VotoProceso extends Model
{
    use Auditable;
    protected $table = 'votos_proceso';

    public $timestamps = false;

    protected $fillable = [
        'proceso_id',
        'respuestas',
        'fecha_voto'
    ];

    protected $casts = [
        'respuestas' => 'array', // Convierte el JSON de respuestas a un Array asociativo
        'fecha_voto' => 'datetime',
    ];

    // --- RELACIONES ---
    public function proceso()
    {
        return $this->belongsTo(ProcesoParticipacion::class, 'proceso_id');
    }
}
