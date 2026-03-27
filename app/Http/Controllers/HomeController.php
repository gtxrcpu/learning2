<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\Soal;
use App\Models\User;
use App\Models\TryoutSiswa;
use App\Models\CourseEnrollment;
use App\Helpers\DummyDataGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Display the homepage (e-learning dashboard)
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            return redirect()->route('login');
        }

        if ($user->isSuperadmin() || $user->isGuru()) {
            return redirect()->route('admin.dashboard');
        }

        // Get courses the student is actually enrolled in
        $enrolledCourseIds = CourseEnrollment::where('user_id', $user->id)
            ->active()
            ->pluck('tugas_id')
            ->toArray();

        // Active (enrolled) courses for "Continue Learning"
        $activeCourses = empty($enrolledCourseIds)
            ? collect()
            : Tugas::with(['sesi'])
                ->where('status', true)
                ->whereIn('id', $enrolledCourseIds)
                ->latest()
                ->take(3)
                ->get();

        // Per-course attempt status for button label logic
        // Values: 'sedang_mengerjakan' | 'selesai' | null (never started)
        $courseAttemptStatus = empty($enrolledCourseIds)
            ? []
            : TryoutSiswa::where('user_id', $user->id)
                ->whereIn('tugas_id', $enrolledCourseIds)
                ->orderByDesc('updated_at')
                ->get()
                ->groupBy('tugas_id')
                ->map(fn($attempts) => $attempts->first()->status)
                ->toArray();

        // Recommended courses: top-rated, exclude already enrolled, show free & paid
        $recommendedCourses = Tugas::with(['sesi', 'institusi'])
            ->where('status', true)
            ->where('tipe', 'latihan')
            ->whereNotIn('id', $enrolledCourseIds)
            ->orderByDesc('rating')
            ->orderByDesc('enrollment_count')
            ->take(6)
            ->get();

        // User stats
        $stats = [
            'points' => 100,
            'badges' => 32,
            'certificates' => 12,
            'learning_content' => Soal::count(),
            'learning_time' => 44,
            'daily_goal_current' => 6,
            'daily_goal_total' => 30,
            'longest_streak' => 1,
        ];

        // Get upcoming tugas (real data)
        $upcomingTugas = Tugas::with(['sesi'])
            ->where('status', true)
            ->whereNotNull('waktu_selesai')
            ->where('waktu_selesai', '>=', now())
            ->orderBy('waktu_selesai', 'asc')
            ->take(4)
            ->get();

        // Recommended bundles
        $recommendedBundles = \App\Models\Bundle::with(['courses'])
            ->where('status', true)
            ->where(function ($query) {
                $query->whereNull('valid_end')->orWhere('valid_end', '>=', now());
            })
            ->latest()
            ->take(2)
            ->get();

        return view('home', compact(
            'activeCourses',
            'courseAttemptStatus',
            'recommendedCourses',
            'recommendedBundles',
            'stats',
            'upcomingTugas'
        ));
    }

    public function myLearning()
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            return redirect()->route('login');
        }

        $enrolledCourseIds = CourseEnrollment::where('user_id', $user->id)
            ->active()
            ->pluck('tugas_id')
            ->toArray();

        $inProgressCourses = empty($enrolledCourseIds)
            ? collect()
            : Tugas::with([
                'sesi',
                'tryoutSiswa' => function ($query) use ($user) {
                    $query->where('user_id', $user->id)->with('pengumpulan');
                }
            ])
                ->where('status', true)
                ->whereIn('id', $enrolledCourseIds)
                ->latest()
                ->take(2)
                ->get();

        $newEnrollments = Tugas::with(['sesi', 'institusi'])
            ->where('status', true)
            ->where('tipe', 'latihan')
            ->whereNotIn('id', $enrolledCourseIds)
            ->orderByDesc('rating')
            ->take(3)
            ->get();

        return view('student.my_learning', compact('inProgressCourses', 'newEnrollments'));
    }

    public function catalog()
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            return redirect()->route('login');
        }

        $enrolledCourseIds = CourseEnrollment::where('user_id', $user->id)
            ->active()
            ->pluck('tugas_id')
            ->toArray();

        $catalogCourses = Tugas::with(['sesi', 'user', 'institusi'])
            ->where('status', true)
            ->where('tipe', 'latihan')
            ->latest()
            ->paginate(12);

        $ownedCourses = Tugas::with(['sesi', 'user', 'institusi'])
            ->where('status', true)
            ->whereIn('id', $enrolledCourseIds)
            ->latest()
            ->take(8)
            ->get();

        $categoryList = Tugas::where('status', true)
            ->where('tipe', 'latihan')
            ->select('tipe')
            ->distinct()
            ->pluck('tipe');

        $categorySummary = $categoryList->mapWithKeys(function ($tipe) {
            return [$tipe => Tugas::where('status', true)->where('tipe', $tipe)->count()];
        });

        $ownedCount = count($enrolledCourseIds);
        $lockedCount = Tugas::where('status', true)->where('tipe', 'latihan')->whereNotIn('id', $enrolledCourseIds)->count();
        $freeCourseCount = Tugas::where('status', true)->where('tipe', 'latihan')->where('is_free', true)->count();

        // Ambil Paket Bundle khusus untuk Student View
        $catalogBundles = \App\Models\Bundle::with(['courses'])
            ->where('status', true) // Bundle Active
            ->where(function ($query) {
                // Pastikan bundle masih dalam batas waktu valid jika diset
                $query->whereNull('valid_end')->orWhere('valid_end', '>=', now());
            })
            ->latest()
            ->get();

        return view('student.catalog', compact(
            'catalogCourses',
            'catalogBundles',
            'ownedCourses',
            'enrolledCourseIds',
            'categorySummary',
            'ownedCount',
            'lockedCount',
            'freeCourseCount'
        ));
    }

    public function favorites()
    {
        $favoriteCourses = Tugas::with(['sesi', 'user', 'institusi'])
            ->where('status', true)
            ->where('tipe', 'latihan')
            ->latest()
            ->take(8)
            ->get();

        $recommendedCourses = Tugas::with(['sesi', 'user', 'institusi'])
            ->where('status', true)
            ->where('tipe', 'latihan')
            ->orderByDesc('rating')
            ->skip(4)
            ->take(4)
            ->get();

        return view('student.favorites', compact('favoriteCourses', 'recommendedCourses'));
    }

    public function leaderboard(Request $request)
    {
        $entries = collect(DummyDataGenerator::generateLeaderboardData())
            ->sortByDesc('score')
            ->values();

        $entries = $entries->map(function ($entry, $index) {
            $entry['rank'] = $index + 1;
            $entry['progress'] = max(0, min(100, (int) round(($entry['score'] / 1000) * 100)));
            return $entry;
        });

        $topThree = $entries->take(3);
        $selectedId = $request->route('student');
        $selected = $entries->firstWhere('id', $selectedId) ?? $entries->first();

        return view('student.leaderboard', compact('entries', 'topThree', 'selected'));
    }

    public function apiLeaderboard(Request $request)
    {
        try {
            $periode = $request->query('filter', 'keseluruhan');
            $search = $request->query('search', '');

            $query = User::select('users.id', 'users.name', DB::raw('COALESCE(SUM(tryout_siswa.total_nilai), 0) as total_score'))
                ->leftJoin('tryout_siswa', function ($join) use ($periode) {
                    $join->on('users.id', '=', 'tryout_siswa.user_id')
                        ->where('tryout_siswa.status', 'selesai');

                    if ($periode === 'mingguan') {
                        $join->where('tryout_siswa.waktu_selesai', '>=', now()->startOfWeek());
                    } elseif ($periode === 'bulanan') {
                        $join->where('tryout_siswa.waktu_selesai', '>=', now()->startOfMonth());
                    }
                })
                ->where('users.role', 'siswa');

            if (!empty($search)) {
                $query->where('users.name', 'like', '%' . $search . '%');
            }

            $query->groupBy('users.id', 'users.name')
                ->orderBy('total_score', 'desc')
                ->orderBy('users.id', 'asc');

            $perPage = 7;
            $paginated = $query->paginate($perPage);

            $entries = $paginated->map(function ($user, $index) use ($paginated) {
                $rank = ($paginated->currentPage() - 1) * $paginated->perPage() + $index + 1;
                $trendId = ($user->id + $rank + (int) $user->total_score) % 5;
                $trend = $trendId === 0 ? 'up' : ($trendId === 1 ? 'down' : 'same');

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random',
                    'score' => (int) $user->total_score,
                    'rank' => $rank,
                    'trend' => $trend,
                ];
            });

            return response()->json([
                'data' => $entries,
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
