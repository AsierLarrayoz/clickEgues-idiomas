<?php

namespace App\Modulos\Incidencias\Models;

use App\Modulos\Usuarios\Models\User;
use App\Modulos\Zonas\Models\Zona;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\Auditable;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Incidencia extends Model implements HasMedia
{
    use Auditable, SoftDeletes, HasTranslations, InteractsWithMedia, HasFactory;

    protected $table = 'incidencias';

    /**
     * Spatie Translatable config
     */
    public $translatable = ['titulo', 'descripcion'];
    public $useFallbackLocale = true;

    /**
     * Atributos asignables masivamente.
     * Importante: Deben coincidir con los que usamos en las Actions.
     */
    protected $fillable = [
        'codigo',
        'user_id',
        'categoria_id',
        'urgency_level_id',
        'zona_id',
        'estado_id',
        'titulo',
        'descripcion',
        'latitude',
        'longitude',
        'coordenadas',
        'detalles_direccion'
    ];

    /**
     * Casts de tipos de datos.
     */
    protected $casts = [
        'latitude'   => 'float',
        'longitude'  => 'float',
        'updated_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // =========================================================
    // RELACIONES (Nombres simplificados para Route Model Binding)
    // =========================================================

    public function nivelUrgencia()
    {
        return $this->belongsTo(NivelUrgencia::class, 'urgency_level_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(IncidenciaCategoria::class, 'categoria_id');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoIncidencia::class, 'estado_id');
    }

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class, 'zona_id');
    }

    public function ciudadano(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hilos(): HasMany
    {
        return $this->hasMany(HiloIncidencia::class, 'incidencia_id');
    }

    // =========================================================
    // SCOPES & ACCESORS
    // =========================================================

    /**
     * Mejoramos tu lógica de fallback para traducciones.
     * Intenta el idioma actual, si no existe busca ES, luego EU, y si no, el primero que haya.
     */
    public function getAttributeValue($key)
    {
        if (in_array($key, $this->translatable)) {
            $translations = $this->getTranslations($key);
            $locale = app()->getLocale();

            return $translations[$locale]
                ?? $translations['es']
                ?? $translations['eu']
                ?? (collect($translations)->first() ?? '');
        }

        return parent::getAttributeValue($key);
    }
    public function getFotoUrlAttribute()
    {
        $url = $this->getFirstMediaUrl('incidencias_fotos');

        if (!empty($url)) {
            return $url;
        }

        // Si no tiene foto, devolvemos null
        return null;
    }
}
