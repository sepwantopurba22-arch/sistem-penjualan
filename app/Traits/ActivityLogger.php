<?php

namespace App\Traits;

use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

trait ActivityLogger
{
    public static function bootActivityLogger(): void
    {
        static::created(function ($model) {
            $model->logActivity('create');
        });

        static::updated(function ($model) {
            $model->logActivity('update');
        });

        static::deleted(function ($model) {
            $model->logActivity('delete');
        });
    }

    protected function logActivity(string $action): void
    {
        if (!Auth::check()) {
            return;
        }

        $label = $this->activityLabel();
        $exclude = ['password', 'remember_token', 'email_verified_at'];

        $oldData = null;
        $newData = null;

        if ($action === 'update') {
            $oldData = collect($this->getOriginal())->except($exclude)->toArray();
            $newData = collect($this->getAttributes())->except($exclude)->toArray();
        } elseif ($action === 'create') {
            $newData = collect($this->getAttributes())->except($exclude)->toArray();
        }

        Activity::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model' => get_class($this),
            'model_id' => $this->getKey(),
            'label' => $label,
            'old_data' => $oldData,
            'new_data' => $newData,
        ]);
    }

    protected function activityLabel(): ?string
    {
        if (isset($this->name)) {
            return $this->name;
        }
        if (isset($this->label)) {
            return $this->label;
        }
        return class_basename($this) . ' #' . $this->getKey();
    }
}
