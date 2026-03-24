<?php

namespace App\Modulos\Procesos\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use App\Modulos\Usuarios\Models\User;


class ParticipanteProceso extends Model
{
    use Auditable;
    protected $table = 'participantes_proceso';

    public $timestamps = false;

    protected $fillable = [
        'proceso_id',
        'user_id',
        'fecha_participacion'
    ];

    protected $casts = [
        'fecha_participacion' => 'datetime',
    ];

    // --- RELACIONES ---
    public function proceso()
    {
        return $this->belongsTo(ProcesoParticipacion::class, 'proceso_id');
    }

    public function ciudadano()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
