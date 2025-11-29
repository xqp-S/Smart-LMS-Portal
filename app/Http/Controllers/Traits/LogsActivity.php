<?php

namespace App\Http\Controllers\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    /**
     * Records an audit log entry for a specific action.
     *
     * @param string $action 'created', 'updated', 'deleted'
     * @param object|null $model The model instance that was affected.
     * @param array $oldData
     */
    protected function recordLog(string $action, $model = null, array $oldData = [])
    {
        if (!Auth::check()) {
            return; // Only log authenticated actions
        }

        AuditLog::create([
            'user_id' => Auth::user()->Academic_ID,
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? ($model->exists ? $model->Academic_ID ?? $model->id : null) : null,
            'old_values' => $oldData,
            'new_values' => $model ? $model->getChanges() : null, // Uses Laravel's getChanges()
            'ip_address' => Request::ip(),
        ]);
    }
}
