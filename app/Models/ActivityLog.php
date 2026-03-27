<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    /**
     * Prevent updates and deletes on activity logs.
     */
    protected static function boot()
    {
        parent::boot();

        static::updating(function () {
            return false; // Prevent updates
        });

        static::deleting(function () {
            return false; // Prevent deletes
        });
    }

    /**
     * Get the user who performed this action.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the model that was acted upon (polymorphic).
     */
    public function model()
    {
        return $this->morphTo();
    }

    /**
     * Scope to filter by action.
     */
    public function scopeAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope to filter by model type.
     */
    public function scopeModelType($query, $modelType)
    {
        return $query->where('model_type', $modelType);
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope to get recent logs.
     */
    public function scopeRecent($query, $limit = 50)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Get formatted action description.
     */
    public function getDescriptionAttribute()
    {
        $userName = $this->user ? $this->user->name : 'System';
        $modelName = class_basename($this->model_type);

        return match ($this->action) {
            'created' => "{$userName} created a new {$modelName}",
            'updated' => "{$userName} updated {$modelName}",
            'deleted' => "{$userName} deleted {$modelName}",
            'login' => "{$userName} logged in",
            'logout' => "{$userName} logged out",
            default => "{$userName} performed {$this->action}",
        };
    }

    /**
     * Get changes made (for updates).
     */
    public function getChangesAttribute()
    {
        if ($this->action !== 'updated' || !$this->old_values || !$this->new_values) {
            return [];
        }

        $changes = [];
        foreach ($this->new_values as $key => $newValue) {
            $oldValue = $this->old_values[$key] ?? null;
            if ($oldValue !== $newValue) {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        return $changes;
    }
}
