<?php

declare(strict_types=1);

namespace App\Modulos\Procesos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;
use App\Modulos\Usuarios\Models\User;

class OpcionProceso extends Model implements HasMedia
{
    use Auditable;
    use SoftDeletes;
    use HasTranslations;
    use InteractsWithMedia;

    protected $table = 'opciones_proceso';

    public array $translatable = ['titulo', 'descripcion'];

    protected $fillable = [
        'proceso_id',
        'autor_id',
        'titulo',
        'descripcion',
        'estado',
        'nota_moderacion',
        'orden_visualizacion',
        'total_votos',
        'video_url',
    ];

    protected $casts = [
        'orden_visualizacion' => 'integer',
        'total_votos'         => 'integer',
    ];

    // --- MEDIA LIBRARY ---

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('imagenes')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('documentos')
            ->acceptsMimeTypes(['application/pdf']);

        $this->addMediaCollection('videos')
            ->acceptsMimeTypes(['video/mp4', 'video/webm'])
            ->singleFile(); // Una sola pieza de vídeo por opción
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(400)
            ->height(300)
            ->performOnCollections('imagenes');
    }
    public function getEmbedVideoAttribute(): ?string
    {
        $url = $this->video_url;
        if (!$url) return null;

        if (preg_match('/youtube\.com\/watch\?v=([^\&\?\/]+)/', $url, $id)) {
            return 'https://www.youtube.com/embed/' . $id[1];
        } else if (preg_match('/youtu\.be\/([^\&\?\/]+)/', $url, $id)) {
            return 'https://www.youtube.com/embed/' . $id[1];
        } else if (preg_match('/vimeo\.com\/([0-9]+)/', $url, $id)) {
            return 'https://player.vimeo.com/video/' . $id[1];
        }

        return $url;
    }

    // --- SCOPES ---

    public function scopeOficiales($query)
    {
        return $query->whereIn('estado', ['oficial', 'finalista']);
    }

    public function scopeVisibles($query)
    {
        return $query->whereNotIn('estado', ['borrador', 'descartada']);
    }

    // --- HELPERS ---

    public function esOficial(): bool
    {
        return is_null($this->autor_id);
    }

    public function esCiudadana(): bool
    {
        return ! is_null($this->autor_id);
    }

    // --- RELACIONES ---

    public function proceso(): BelongsTo
    {
        return $this->belongsTo(ProcesoParticipacion::class, 'proceso_id');
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autor_id');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(ComentarioProceso::class, 'opcion_id')
            ->whereNull('parent_id')
            ->latest();
    }
    public function scopeOrderByVotosSiEstaCerrado($query, $proceso)
    {
        // Si el proceso está en fase cerrada, priorizamos el ranking de votos
        if ($proceso->faseActual && $proceso->faseActual->codigo === 'cerrada') {
            return $query->orderBy('total_votos', 'desc');
        }

        // Por defecto, usamos el orden administrativo
        return $query->orderBy('orden_visualizacion', 'asc');
    }
}
