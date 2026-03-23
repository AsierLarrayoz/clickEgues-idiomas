<?php

namespace App\Modulos\Reservas\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class EstadoReserva extends Model
{
    use HasTranslations;
    protected $table = 'estados_reservas';
    public $translatable = ['nombre'];

    protected $fillable = ['codigo', 'nombre', 'color_hex'];

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'estado_id');
    }
}
