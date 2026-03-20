<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Traits\Auditable; // Si sigues usando tu trait para logs

class Espacio extends Model
{
    use HasTranslations, Auditable;

    protected $table = 'espacios';
    public $translatable = ['nombre', 'descripcion'];

    protected $fillable = [
        'nombre',
        'descripcion',
        'duracion_slot_minutos',
        'max_slots_reserva',
        'antelacion_minima_horas',
        'dias_visibles_futuro',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // --- RELACIONES ---
    public function horarios()
    {
        return $this->hasMany(HorarioEspacio::class);
    }

    public function bloqueos()
    {
        return $this->hasMany(BloqueoEspacio::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}
