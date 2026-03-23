<?php

namespace App\Modulos\Incidencias\Models;

use App\Modulos\Departamentos\Models\Departamento;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use Spatie\Translatable\HasTranslations;

class IncidenciaCategoria extends Model
{
    protected $table = 'incidencia_categorias';
    use Auditable;
    use HasTranslations;
    public $translatable = ['nombre'];

    protected $fillable = ['departamento_id', 'nombre', 'urgency_level_id', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function nivelUrgencia()
    {
        return $this->belongsTo(NivelUrgencia::class, 'urgency_level_id');
    }

    public function incidencias()
    {
        return $this->hasMany(Incidencia::class, 'categoria_id');
    }
}
