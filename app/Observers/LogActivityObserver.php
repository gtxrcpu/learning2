<?php

namespace App\Observers;

use App\Services\ActivityLogger;

class LogActivityObserver
{
    protected $activityLogger;

    public function __construct(ActivityLogger $activityLogger)
    {
        $this->activityLogger = $activityLogger;
    }

    /**
     * Handle the model "created" event.
     */
    public function created($model): void
    {
        $this->activityLogger->logCreated($model);
    }

    /**
     * Handle the model "updated" event.
     */
    public function updated($model): void
    {
        $this->activityLogger->logUpdated($model, $model->getOriginal());
    }

    /**
     * Handle the model "deleted" event.
     */
    public function deleted($model): void
    {
        $this->activityLogger->logDeleted($model);
    }
}
