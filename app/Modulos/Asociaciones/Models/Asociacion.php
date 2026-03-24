<?php

namespace App\Modulos\Asociaciones\Models;

use App\Modulos\Usuarios\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Asociacion extends Model
{
    use SoftDeletes;
    use Auditable;

    protected $table = 'asociaciones';

    protected $fillable = [
        'nombre',
        'cif',
        'descripcion',
        'email',
        'telefono',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // --- RELACIONES ---

    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'asociacion_user', 'asociacion_id', 'user_id')
            ->withPivot(['estado_id', 'aprobada_por', 'fecha_resuelta', 'is_manager', 'can_reserve'])
            ->withTimestamps();
    }
}
