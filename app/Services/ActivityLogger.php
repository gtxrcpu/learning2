<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Log an activity
     *
     * @param string $action
     * @param string|null $modelType
     * @param int|null $modelId
     * @param array|null $oldValues
     * @param array|null $newValues
     * @param int|null $userId
     * @return ActivityLog
     */
    public function log(
        string $action,
        ?string $modelType = null,
        ?int $modelId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'old_values' => $oldValues ? $this->filterSensitiveData($oldValues) : null,
            'new_values' => $newValues ? $this->filterSensitiveData($newValues) : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log a create action
     *
     * @param object $model
     * @return ActivityLog
     */
    public function logCreated($model): ActivityLog
    {
        return $this->log(
            'created',
            get_class($model),
            $model->id,
            null,
            $model->toArray()
        );
    }

    /**
     * Log an update action
     *
     * @param object $model
     * @param array $oldValues
     * @return ActivityLog
     */
    public function logUpdated($model, array $oldValues): ActivityLog
    {
        return $this->log(
            'updated',
            get_class($model),
            $model->id,
            $oldValues,
            $model->toArray()
        );
    }

    /**
     * Log a delete action
     *
     * @param object $model
     * @return ActivityLog
     */
    public function logDeleted($model): ActivityLog
    {
        return $this->log(
            'deleted',
            get_class($model),
            $model->id,
            $model->toArray(),
            null
        );
    }

    /**
     * Log a login action
     *
     * @param int $userId
     * @return ActivityLog
     */
    public function logLogin(int $userId): ActivityLog
    {
        return $this->log('login', null, null, null, null, $userId);
    }

    /**
     * Log a logout action
     *
     * @param int $userId
     * @return ActivityLog
     */
    public function logLogout(int $userId): ActivityLog
    {
        return $this->log('logout', null, null, null, null, $userId);
    }

    /**
     * Filter sensitive data from arrays
     *
     * @param array $data
     * @return array
     */
    protected function filterSensitiveData(array $data): array
    {
        $sensitiveFields = ['password', 'remember_token', 'api_token'];

        foreach ($sensitiveFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = '[REDACTED]';
            }
        }

        return $data;
    }

    /**
     * Get recent activity logs
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecentLogs(int $limit = 50)
    {
        return ActivityLog::with('user')
            ->recent($limit)
            ->get();
    }

    /**
     * Get activity logs for a specific user
     *
     * @param int $userId
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserLogs(int $userId, int $limit = 50)
    {
        return ActivityLog::with('user')
            ->where('user_id', $userId)
            ->recent($limit)
            ->get();
    }

    /**
     * Get activity logs for a specific model
     *
     * @param string $modelType
     * @param int $modelId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getModelLogs(string $modelType, int $modelId)
    {
        return ActivityLog::with('user')
            ->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
