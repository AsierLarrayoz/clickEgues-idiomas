<?php

namespace App\Modulos\Usuarios\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class MetodoVerificacion extends Model
{

    use HasTranslations;
    protected $table = 'metodos_verificacion';
    public $translatable = ['nombre'];

    protected $fillable = [
        'codigo',
        'nombre',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // --- RELACIONES ---

    public function users()
    {
        return $this->hasMany(User::class, 'metodo_verificacion_id');
    }
}
