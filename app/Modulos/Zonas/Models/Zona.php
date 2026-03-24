<?php

namespace App\Modulos\Zonas\Models;

use App\Modulos\Incidencias\Models\Incidencia;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use Spatie\Translatable\HasTranslations;

class Zona extends Model
{
    use Auditable;
    use HasTranslations;
    protected $table = 'zonas';
    public $translatable = ['nombre'];

    protected $fillable = ['nombre', 'poligono', 'is_active', 'color_hex'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function incidencias()
    {
        return $this->hasMany(Incidencia::class, 'zona_id');
    }
}
