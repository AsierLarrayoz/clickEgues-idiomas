<?php

namespace App\Modulos\Reservas\Models;

use App\Modulos\Asociaciones\Models\Asociacion;
use App\Modulos\Usuarios\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use App\Traits\Auditable;

class Reserva extends Model
{
    use SoftDeletes, HasTranslations, Auditable;

    protected $table = 'reservas';
    public $translatable = ['razon_cancelacion'];

    protected $fillable = [
        'espacio_id',
        'asociacion_id',
        'user_id',
        'start_at',
        'end_at',
        'estado',
        'razon_cancelacion'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    // --- RELACIONES ---
    public function espacio()
    {
        return $this->belongsTo(Espacio::class);
    }

    public function asociacion()
    {
        return $this->belongsTo(Asociacion::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // --- MÉTODOS ÚTILES (Magia matemática) ---

    // Calcula cuántos minutos dura la reserva
    public function getDuracionMinutosAttribute()
    {
        return $this->start_at->diffInMinutes($this->end_at);
    }

    // Calcula cuántos "slots" del espacio consume esta reserva
    public function getSlotsConsumidosAttribute()
    {
        if (!$this->espacio) return 0;
        return $this->duracion_minutos / $this->espacio->duracion_slot_minutos;
    }
}
