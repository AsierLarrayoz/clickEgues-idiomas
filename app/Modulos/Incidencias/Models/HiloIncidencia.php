<?php

namespace App\Modulos\Incidencias\Models;

use App\Modulos\Usuarios\Models\User;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use Spatie\Translatable\HasTranslations;

class HiloIncidencia extends Model
{
    use Auditable;
    use HasTranslations;
    protected $table = 'hilos_incidencia';
    public $translatable = ['mensaje'];
    protected $fillable = [
        'incidencia_id',
        'user_id',
        'mensaje',
        'antiguo_estado_id',
        'nuevo_estado_id',
        'es_interna'
    ];

    protected $casts = [
        'es_interna' => 'boolean',
    ];

    // --- RELACIONES ---

    public function incidencia()
    {
        return $this->belongsTo(Incidencia::class, 'incidencia_id');
    }

    public function autor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function estadoAntiguo()
    {
        return $this->belongsTo(EstadoIncidencia::class, 'antiguo_estado_id');
    }

    public function estadoNuevo()
    {
        return $this->belongsTo(EstadoIncidencia::class, 'nuevo_estado_id');
    }
}
