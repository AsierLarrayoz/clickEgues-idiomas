<?php

namespace App\Modulos\Reservas\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Traits\Auditable;
use Illuminate\Support\Facades\Storage;

class Espacio extends Model
{
    use HasTranslations, Auditable;

    protected $table = 'espacios';
    public $translatable = ['nombre', 'descripcion'];

    protected $fillable = [
        'nombre',
        'foto',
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
    public function getFotoUrlAttribute()
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return Storage::url($this->foto);
        }

        $nombre = urlencode($this->getTranslation('nombre', 'es') ?? 'Espacio');
        return "https://ui-avatars.com/api/?name={$nombre}&background=E9F3FF&color=009ef7&size=150&bold=true";
    }
}
