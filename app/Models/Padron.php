<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable; // Importamos nuestro sistema de logs

class Padron extends Model
{
    use Auditable; // Queremos saber si alguien altera el censo

    // Forzamos el nombre de la tabla
    protected $table = 'padron';

    protected $fillable = [
        'dni',
        'nombre',
        'fecha_nacimiento',
        'is_active',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Un registro del padrón podría estar vinculado a un usuario del sistema
     * (Útil para cruzar datos en el panel de administración)
     */
    public function usuarioVinculado()
    {
        return $this->hasOne(User::class, 'dni', 'dni');
    }
}
