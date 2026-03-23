<?php

namespace App\Models;

use App\Modulos\Asociaciones\Models\Asociacion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Traits\Auditable;

class User extends Authenticatable
{
    use Auditable;
    use HasFactory, Notifiable, SoftDeletes;
    use HasRoles;

    protected $table = 'users';

    protected $fillable = [
        'nombre',
        'apellido_uno',
        'apellido_dos',
        'email',
        'password',
        'dni',
        'telefono',
        'fecha_nacimiento',
        'is_verified',
        'metodo_verificacion_id',
        'verified_at',
        'mobile_bridge_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'mobile_bridge_token', // Oculto por seguridad en respuestas JSON/Arrays
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'verified_at' => 'datetime',
        'is_verified' => 'boolean',
        'password' => 'hashed',
    ];

    // --- RELACIONES ---
    public function datosPadron()
    {
        // Un usuario "pertenece" a una ficha del padrón a través de su DNI
        return $this->belongsTo(Padron::class, 'dni', 'dni');
    }

    public function metodoVerificacion()
    {
        return $this->belongsTo(MetodoVerificacion::class, 'metodo_verificacion_id');
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class, 'user_id');
    }

    public function asociaciones()
    {
        return $this->belongsToMany(Asociacion::class, 'asociacion_user', 'user_id', 'asociacion_id')
            ->withPivot(['estado_id', 'aprobada_por', 'fecha_resuelta', 'can_reserve'])
            ->withTimestamps();
    }
    public function asociacionesAdministradas()
    {
        return $this->belongsToMany(Asociacion::class, 'asociacion_user')
            ->wherePivot('is_manager', true)
            ->withPivot(['estado_id', 'is_manager']);
    }
}
