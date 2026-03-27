<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentAttendance;
use App\Models\Notification;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttendanceApiController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Get attendance records for a student
     *
     * @param Request $request
     * @param User $student
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, User $student)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $status = $request->get('status');

        $query = $student->attendance()->with('markedBy');

        if ($startDate && $endDate) {
            $query->dateRange($startDate, $endDate);
        }

        if ($status) {
            $query->status($status);
        }

        $attendance = $query->orderBy('date', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $attendance
        ]);
    }

    /**
     * Mark attendance for a student
     *
     * @param Request $request
     * @param User $student
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, User $student)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if attendance already exists for this date
        $existing = StudentAttendance::where('user_id', $student->id)
            ->where('date', $request->date)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance already marked for this date'
            ], 422);
        }

        $attendance = StudentAttendance::create([
            'user_id' => $student->id,
            'date' => $request->date,
            'status' => $request->status,
            'notes' => $request->notes,
            'marked_by' => auth()->id(),
        ]);

        // Create notification for student
        Notification::create([
            'user_id' => $student->id,
            'type' => 'attendance_marked',
            'title' => 'Attendance Marked',
            'message' => 'Your attendance for ' . $attendance->date->format('d M Y') . ' has been marked as ' . $attendance->status_label,
            'data' => [
                'attendance_id' => $attendance->id,
                'date' => $attendance->date->toDateString(),
                'status' => $attendance->status,
            ],
        ]);

        // Invalidate cache
        $this->cacheService->invalidateStudentAttendance($student->id);

        return response()->json([
            'success' => true,
            'message' => 'Attendance marked successfully',
            'data' => $attendance->load('markedBy')
        ], 201);
    }

    /**
     * Update attendance record
     *
     * @param Request $request
     * @param StudentAttendance $attendance
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, StudentAttendance $attendance)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'sometimes|in:present,absent,late,excused',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $attendance->update($request->only(['status', 'notes']));

        // Create notification for student
        Notification::create([
            'user_id' => $attendance->user_id,
            'type' => 'attendance_marked',
            'title' => 'Attendance Updated',
            'message' => 'Your attendance for ' . $attendance->date->format('d M Y') . ' has been updated to ' . $attendance->status_label,
            'data' => [
                'attendance_id' => $attendance->id,
                'date' => $attendance->date->toDateString(),
                'status' => $attendance->status,
            ],
        ]);

        // Invalidate cache
        $this->cacheService->invalidateStudentAttendance($attendance->user_id);

        return response()->json([
            'success' => true,
            'message' => 'Attendance updated successfully',
            'data' => $attendance->load('markedBy')
        ]);
    }

    /**
     * Delete attendance record
     *
     * @param StudentAttendance $attendance
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(StudentAttendance $attendance)
    {
        $userId = $attendance->user_id;
        $attendance->delete();

        // Invalidate cache
        $this->cacheService->invalidateStudentAttendance($userId);

        return response()->json([
            'success' => true,
            'message' => 'Attendance deleted successfully'
        ]);
    }

    /**
     * Get attendance for the authenticated student
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function myAttendance(Request $request)
    {
        $user = auth()->user();
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = $user->attendance()->with('markedBy');

        if ($startDate && $endDate) {
            $query->dateRange($startDate, $endDate);
        }

        $attendance = $query->orderBy('date', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $attendance
        ]);
    }
}
