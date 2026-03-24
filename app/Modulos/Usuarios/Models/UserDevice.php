<?php

namespace App\Modulos\Usuarios\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class UserDevice extends Model
{
    use Auditable;
    protected $table = 'user_devices';

    protected $fillable = [
        'user_id',
        'expo_push_token',
        'device_name',
        'platform',
    ];

    // --- RELACIONES ---

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
