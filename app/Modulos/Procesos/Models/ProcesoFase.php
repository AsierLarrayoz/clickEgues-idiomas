<?php

namespace App\Modulos\Procesos\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use Spatie\Translatable\HasTranslations;

class ProcesoFase extends Model
{
    use Auditable;
    protected $table = 'proceso_fases';
    use HasTranslations;
    public $translatable = ['nombre'];
    protected $fillable = ['codigo', 'nombre', 'orden_visualizacion'];

    public function procesos()
    {
        return $this->hasMany(ProcesoParticipacion::class, 'fase_actual_id');
    }
}
