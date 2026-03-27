<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// Private channel for individual students
Broadcast::channel('student.{userId}', function ($user, $userId) {
    // Student can only listen to their own channel
    // Admin/Guru can listen to any student channel
    return (int) $user->id === (int) $userId || $user->isAdmin();
});

// Private channel for admin dashboard
Broadcast::channel('admin.dashboard', function ($user) {
    // Only admin and guru can listen to admin dashboard
    return $user->isAdmin();
});

// Public channel for announcements (all students)
Broadcast::channel('announcements', function ($user) {
    // All authenticated users can listen
    return true;
});
