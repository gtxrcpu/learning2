<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register model observers for activity logging
        \App\Models\User::observe(\App\Observers\LogActivityObserver::class);
        \App\Models\StudentGrade::observe(\App\Observers\LogActivityObserver::class);
        \App\Models\StudentAttendance::observe(\App\Observers\LogActivityObserver::class);
    }
}
