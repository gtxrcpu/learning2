<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CacheService
{
    /**
     * Cache TTL constants (in seconds)
     */
    const TTL_STUDENT_DATA = 3600; // 1 hour
    const TTL_GRADES = 1800; // 30 minutes
    const TTL_ATTENDANCE = 1800; // 30 minutes
    const TTL_NOTIFICATIONS = 300; // 5 minutes
    const TTL_ACTIVITY_LOGS = 600; // 10 minutes

    /**
     * Cache key prefixes
     */
    const PREFIX_STUDENT = 'student:';
    const PREFIX_GRADES = 'grades:';
    const PREFIX_ATTENDANCE = 'attendance:';
    const PREFIX_NOTIFICATIONS = 'notifications:';
    const PREFIX_ACTIVITY_LOGS = 'activity_logs:';

    /**
     * Get student data from cache or database
     *
     * @param int $userId
     * @param callable $callback
     * @return mixed
     */
    public function getStudentData(int $userId, callable $callback)
    {
        $key = self::PREFIX_STUDENT . $userId;

        return Cache::tags(['students'])->remember($key, self::TTL_STUDENT_DATA, function () use ($callback, $key) {
            Log::info('Cache miss for student data', ['key' => $key]);
            return $callback();
        });
    }

    /**
     * Get student grades from cache
     *
     * @param int $userId
     * @param callable $callback
     * @return mixed
     */
    public function getStudentGrades(int $userId, callable $callback)
    {
        $key = self::PREFIX_GRADES . $userId;

        return Cache::tags(['grades', 'student:' . $userId])->remember($key, self::TTL_GRADES, function () use ($callback, $key) {
            Log::info('Cache miss for student grades', ['key' => $key]);
            return $callback();
        });
    }

    /**
     * Get student attendance from cache
     *
     * @param int $userId
     * @param callable $callback
     * @return mixed
     */
    public function getStudentAttendance(int $userId, callable $callback)
    {
        $key = self::PREFIX_ATTENDANCE . $userId;

        return Cache::tags(['attendance', 'student:' . $userId])->remember($key, self::TTL_ATTENDANCE, function () use ($callback, $key) {
            Log::info('Cache miss for student attendance', ['key' => $key]);
            return $callback();
        });
    }

    /**
     * Get user notifications from cache
     *
     * @param int $userId
     * @param callable $callback
     * @return mixed
     */
    public function getUserNotifications(int $userId, callable $callback)
    {
        $key = self::PREFIX_NOTIFICATIONS . $userId;

        return Cache::tags(['notifications', 'user:' . $userId])->remember($key, self::TTL_NOTIFICATIONS, function () use ($callback, $key) {
            Log::info('Cache miss for user notifications', ['key' => $key]);
            return $callback();
        });
    }

    /**
     * Get activity logs from cache
     *
     * @param string $cacheKey
     * @param callable $callback
     * @return mixed
     */
    public function getActivityLogs(string $cacheKey, callable $callback)
    {
        $key = self::PREFIX_ACTIVITY_LOGS . $cacheKey;

        return Cache::tags(['activity_logs'])->remember($key, self::TTL_ACTIVITY_LOGS, function () use ($callback, $key) {
            Log::info('Cache miss for activity logs', ['key' => $key]);
            return $callback();
        });
    }

    /**
     * Invalidate student data cache
     *
     * @param int $userId
     * @return void
     */
    public function invalidateStudentData(int $userId): void
    {
        Cache::tags(['students'])->forget(self::PREFIX_STUDENT . $userId);
        Cache::tags(['student:' . $userId])->flush();
        Log::info('Invalidated student data cache', ['user_id' => $userId]);
    }

    /**
     * Invalidate student grades cache
     *
     * @param int $userId
     * @return void
     */
    public function invalidateStudentGrades(int $userId): void
    {
        Cache::tags(['grades'])->forget(self::PREFIX_GRADES . $userId);
        Cache::tags(['student:' . $userId])->flush();
        Log::info('Invalidated student grades cache', ['user_id' => $userId]);
    }

    /**
     * Invalidate student attendance cache
     *
     * @param int $userId
     * @return void
     */
    public function invalidateStudentAttendance(int $userId): void
    {
        Cache::tags(['attendance'])->forget(self::PREFIX_ATTENDANCE . $userId);
        Cache::tags(['student:' . $userId])->flush();
        Log::info('Invalidated student attendance cache', ['user_id' => $userId]);
    }

    /**
     * Invalidate user notifications cache
     *
     * @param int $userId
     * @return void
     */
    public function invalidateUserNotifications(int $userId): void
    {
        Cache::tags(['notifications'])->forget(self::PREFIX_NOTIFICATIONS . $userId);
        Cache::tags(['user:' . $userId])->flush();
        Log::info('Invalidated user notifications cache', ['user_id' => $userId]);
    }

    /**
     * Invalidate all caches for a student
     *
     * @param int $userId
     * @return void
     */
    public function invalidateAllStudentCaches(int $userId): void
    {
        Cache::tags(['student:' . $userId])->flush();
        Log::info('Invalidated all student caches', ['user_id' => $userId]);
    }

    /**
     * Clear all application caches
     *
     * @return void
     */
    public function clearAll(): void
    {
        Cache::flush();
        Log::warning('Cleared all application caches');
    }
}
