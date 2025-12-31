<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Models\Activity;

class ActivityLog extends Activity
{
    /**
     * Scope a query to only include activities for a given log name.
     */
    public function scopeForLogName(Builder $query, string $logName): Builder
    {
        return $query->where('log_name', $logName);
    }


    /**
     * Scope a query to only include activities related to a specific model instance.
     */
    public function scopeForSubject(Builder $query, object $model): Builder
    {
        return $query
            ->where('subject_type', get_class($model))
            ->where('subject_id', $model->id);
    }
}
