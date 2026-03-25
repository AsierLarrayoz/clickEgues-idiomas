<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class TextoLegal extends Model
{
    use HasTranslations;

    protected $table = 'textos_legales';

    protected $fillable = [
        'slug',
        'titulo',
        'contenido',
        'is_active',
    ];

    public $translatable = ['titulo', 'contenido'];
}
