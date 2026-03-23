<?php

namespace App\Modulos\Reservas\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioEspacio extends Model
{
    protected $table = 'horarios_espacios';

    protected $fillable = [
        'espacio_id',
        'dia_semana',
        'start_time',
        'end_time'
    ];

    protected $casts = [
        // Casteamos a datetime para poder operar fácilmente con Carbon si hace falta
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function espacio()
    {
        return $this->belongsTo(Espacio::class);
    }
}
