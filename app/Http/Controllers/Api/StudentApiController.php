<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentGrade;
use App\Models\StudentAttendance;
use App\Events\StudentDataUpdated;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentApiController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Display a listing of students
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $search = $request->get('search');
        $role = $request->get('role', 'siswa');

        $query = User::query()->where('role', $role);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $students = $query->with(['institusi'])->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $students
        ]);
    }

    /**
     * Store a newly created student
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:siswa,guru,superadmin',
            'institusi_id' => 'nullable|exists:institusi,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $student = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'institusi_id' => $request->institusi_id,
            'status' => $request->get('status', true),
        ]);

        // Broadcast event
        event(new StudentDataUpdated($student, 'created', $student->toArray()));

        return response()->json([
            'success' => true,
            'message' => 'Student created successfully',
            'data' => $student
        ], 201);
    }

    /**
     * Display the specified student
     *
     * @param User $student
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(User $student)
    {
        $student->load(['institusi', 'grades.tugas', 'attendance']);

        return response()->json([
            'success' => true,
            'data' => $student
        ]);
    }

    /**
     * Update the specified student
     *
     * @param Request $request
     * @param User $student
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, User $student)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $student->id,
            'password' => 'sometimes|string|min:6',
            'role' => 'sometimes|in:siswa,guru,superadmin',
            'institusi_id' => 'nullable|exists:institusi,id',
            'status' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $oldValues = $student->toArray();

        $student->update($request->only([
            'name',
            'email',
            'role',
            'institusi_id',
            'status'
        ]));

        if ($request->has('password')) {
            $student->update(['password' => bcrypt($request->password)]);
        }

        // Invalidate cache
        $this->cacheService->invalidateAllStudentCaches($student->id);

        // Broadcast event
        event(new StudentDataUpdated($student, 'updated', [
            'old' => $oldValues,
            'new' => $student->toArray()
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Student updated successfully',
            'data' => $student
        ]);
    }

    /**
     * Remove the specified student
     *
     * @param User $student
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(User $student)
    {
        $student->delete();

        // Invalidate cache
        $this->cacheService->invalidateAllStudentCaches($student->id);

        // Broadcast event
        event(new StudentDataUpdated($student, 'deleted', $student->toArray()));

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully'
        ]);
    }
}
