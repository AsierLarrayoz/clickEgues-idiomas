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
use App\Modulos\Usuarios\Models\User;

class ComentarioProceso extends Model implements HasMedia
{
    use Auditable;
    use SoftDeletes;
    use InteractsWithMedia;

    protected $table = 'comentarios_proceso';

    protected $fillable = [
        'proceso_id',
        'opcion_id',
        'autor_id',
        'parent_id',
        'cuerpo',
        'estado',
    ];

    // --- MEDIA LIBRARY ---
    // Permite adjuntar imágenes o PDFs como evidencia en un comentario

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('adjuntos')
            ->acceptsMimeTypes([
                'image/jpeg',
                'image/png',
                'image/webp',
                'application/pdf',
            ]);
    }

    // --- SCOPES ---

    public function scopeVisibles($query)
    {
        return $query->where('estado', 'visible');
    }

    // --- HELPERS ---

    public function esRespuesta(): bool
    {
        return ! is_null($this->parent_id);
    }

    public function esSobreElProceso(): bool
    {
        return is_null($this->opcion_id);
    }

    // --- RELACIONES ---

    public function proceso(): BelongsTo
    {
        return $this->belongsTo(ProcesoParticipacion::class, 'proceso_id');
    }

    public function opcion(): BelongsTo
    {
        return $this->belongsTo(OpcionProceso::class, 'opcion_id');
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autor_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('created_at');
    }
}
