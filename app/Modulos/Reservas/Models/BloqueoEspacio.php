<?php

namespace App\Modulos\Reservas\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class BloqueoEspacio extends Model
{
    use HasTranslations;

    protected $table = 'bloqueos_espacios';
    public $translatable = ['motivo'];

    protected $fillable = [
        'espacio_id',
        'start_at',
        'end_at',
        'motivo'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function espacio()
    {
        return $this->belongsTo(Espacio::class);
    }
}
