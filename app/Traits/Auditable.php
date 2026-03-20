<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    // Este método se ejecuta automáticamente cuando arranca el modelo
    protected static function bootAuditable()
    {
        static::created(function ($model) {
            static::logChange($model, 'created');
        });

        static::updated(function ($model) {
            static::logChange($model, 'updated');
        });

        static::deleted(function ($model) {
            static::logChange($model, 'deleted');
        });
    }

    protected static function logChange($model, $action)
    {
        $oldValues = null;
        $newValues = $model->getAttributes();

        if ($action === 'updated') {
            $newValues = $model->getDirty();
            $oldValues = array_intersect_key($model->getOriginal(), $newValues);
        }

        if ($action === 'deleted') {
            $newValues = null;
            $oldValues = $model->getAttributes();
        }

        $exclude = ['poligono'];

        if (is_array($newValues)) {
            $newValues = array_diff_key($newValues, array_flip($exclude));
        }
        if (is_array($oldValues)) {
            $oldValues = array_diff_key($oldValues, array_flip($exclude));
        }
        // -----------------------------------------------------------------------

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => [
                'url' => request()->fullUrl(),
                'method' => request()->method(),
            ],
        ]);
    }
}
