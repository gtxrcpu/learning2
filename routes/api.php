<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentApiController;
use App\Http\Controllers\Api\GradeApiController;
use App\Http\Controllers\Api\AttendanceApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\CalendarApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected routes (JWT authentication required)
Route::middleware(['auth:api'])->group(function () {

    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Student management routes (admin/guru only)
    Route::middleware(['role:superadmin,guru'])->group(function () {
        Route::apiResource('students', StudentApiController::class);

        // Student grades
        Route::get('students/{student}/grades', [GradeApiController::class, 'index']);
        Route::post('students/{student}/grades', [GradeApiController::class, 'store']);
        Route::put('grades/{grade}', [GradeApiController::class, 'update']);
        Route::delete('grades/{grade}', [GradeApiController::class, 'destroy']);

        // Student attendance
        Route::get('students/{student}/attendance', [AttendanceApiController::class, 'index']);
        Route::post('students/{student}/attendance', [AttendanceApiController::class, 'store']);
        Route::put('attendance/{attendance}', [AttendanceApiController::class, 'update']);
        Route::delete('attendance/{attendance}', [AttendanceApiController::class, 'destroy']);
    });

    // Notification routes (all authenticated users)
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationApiController::class, 'index']);
        Route::get('/unread', [NotificationApiController::class, 'unread']);
        Route::put('/{notification}/read', [NotificationApiController::class, 'markAsRead']);
        Route::post('/read-all', [NotificationApiController::class, 'markAllAsRead']);
        Route::delete('/{notification}', [NotificationApiController::class, 'destroy']);
    });

    // Student can view their own data
    Route::middleware(['role:siswa'])->group(function () {
        Route::get('/my/grades', [GradeApiController::class, 'myGrades']);
        Route::get('/my/attendance', [AttendanceApiController::class, 'myAttendance']);
    });

    // Calendar events (all authenticated users)
    Route::get('/calendar/events', [CalendarApiController::class, 'getEvents']);
});

// Rate limiting: 60 requests per minute
Route::middleware(['throttle:60,1'])->group(function () {
    // All API routes are already rate limited
});
