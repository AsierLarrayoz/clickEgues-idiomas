<?php

namespace App\Modulos\Departamentos\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use Spatie\Translatable\HasTranslations;
use App\Modulos\Incidencias\Models\IncidenciaCategoria;
use App\Modulos\Usuarios\Models\User;

class Departamento extends Model
{
    use Auditable;
    use HasTranslations;

    protected $table = 'departamentos';
    public $translatable = ['nombre'];

    // 1. Quitamos 'responsable_user_id' de aquí. Ahora el control lo lleva la tabla pivot.
    protected $fillable = ['nombre', 'email'];

    // --- NUEVAS RELACIONES DE USUARIOS ---

    public function trabajadores()
    {
        return $this->belongsToMany(User::class, 'departamento_user')
            ->withPivot('is_manager')
            ->withTimestamps();
    }

    public function responsables()
    {
        return $this->belongsToMany(User::class, 'departamento_user')
            ->wherePivot('is_manager', true)
            ->withPivot('is_manager')
            ->withTimestamps();
    }

    public function categorias()
    {
        return $this->hasMany(IncidenciaCategoria::class, 'departamento_id');
    }
}
