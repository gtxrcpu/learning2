<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentGrade;
use App\Models\Notification;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GradeApiController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Get grades for a student
     *
     * @param User $student
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(User $student)
    {
        $grades = $this->cacheService->getStudentGrades($student->id, function () use ($student) {
            return $student->grades()->with(['tugas', 'gradedBy'])->get();
        });

        return response()->json([
            'success' => true,
            'data' => $grades
        ]);
    }

    /**
     * Store a new grade for a student
     *
     * @param Request $request
     * @param User $student
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, User $student)
    {
        $validator = Validator::make($request->all(), [
            'tugas_id' => 'required|exists:tugas,id',
            'grade' => 'required|numeric|min:0',
            'max_grade' => 'required|numeric|min:0',
            'feedback' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $grade = StudentGrade::create([
            'user_id' => $student->id,
            'tugas_id' => $request->tugas_id,
            'grade' => $request->grade,
            'max_grade' => $request->max_grade,
            'feedback' => $request->feedback,
            'graded_by' => auth()->id(),
            'graded_at' => now(),
        ]);

        // Create notification for student
        Notification::create([
            'user_id' => $student->id,
            'type' => 'grade_update',
            'title' => 'New Grade Posted',
            'message' => 'You received a grade for ' . $grade->tugas->judul,
            'data' => [
                'grade_id' => $grade->id,
                'tugas_id' => $grade->tugas_id,
                'grade' => $grade->grade,
                'percentage' => $grade->percentage,
            ],
        ]);

        // Invalidate cache
        $this->cacheService->invalidateStudentGrades($student->id);

        return response()->json([
            'success' => true,
            'message' => 'Grade created successfully',
            'data' => $grade->load(['tugas', 'gradedBy'])
        ], 201);
    }

    /**
     * Update a grade
     *
     * @param Request $request
     * @param StudentGrade $grade
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, StudentGrade $grade)
    {
        $validator = Validator::make($request->all(), [
            'grade' => 'sometimes|numeric|min:0',
            'max_grade' => 'sometimes|numeric|min:0',
            'feedback' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $grade->update($request->only(['grade', 'max_grade', 'feedback']));
        $grade->update(['graded_at' => now()]);

        // Create notification for student
        Notification::create([
            'user_id' => $grade->user_id,
            'type' => 'grade_update',
            'title' => 'Grade Updated',
            'message' => 'Your grade for ' . $grade->tugas->judul . ' has been updated',
            'data' => [
                'grade_id' => $grade->id,
                'tugas_id' => $grade->tugas_id,
                'grade' => $grade->grade,
                'percentage' => $grade->percentage,
            ],
        ]);

        // Invalidate cache
        $this->cacheService->invalidateStudentGrades($grade->user_id);

        return response()->json([
            'success' => true,
            'message' => 'Grade updated successfully',
            'data' => $grade->load(['tugas', 'gradedBy'])
        ]);
    }

    /**
     * Delete a grade
     *
     * @param StudentGrade $grade
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(StudentGrade $grade)
    {
        $userId = $grade->user_id;
        $grade->delete();

        // Invalidate cache
        $this->cacheService->invalidateStudentGrades($userId);

        return response()->json([
            'success' => true,
            'message' => 'Grade deleted successfully'
        ]);
    }

    /**
     * Get grades for the authenticated student
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function myGrades()
    {
        $user = auth()->user();

        $grades = $this->cacheService->getStudentGrades($user->id, function () use ($user) {
            return $user->grades()->with(['tugas', 'gradedBy'])->get();
        });

        return response()->json([
            'success' => true,
            'data' => $grades
        ]);
    }
}
