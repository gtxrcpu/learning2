<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\User;
use App\Models\Soal;
use App\Models\TryoutSiswa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function index()
    {
        // Get statistics
        $stats = [
            'total_tryouts' => Tugas::count(),
            'active_students' => User::siswa()->active()->count(),
            'total_questions' => Soal::count(),
            'avg_score' => round(TryoutSiswa::where('status', 'selesai')->avg('total_nilai') ?? 0, 1),
            'completed_tryouts' => TryoutSiswa::where('status', 'selesai')->count(),
            'in_progress' => TryoutSiswa::where('status', 'sedang_mengerjakan')->count(),
        ];

        // Get tryouts with related data
        $tryouts = Tugas::with([
            'sesi' => function ($query) {
                $query->withCount('soal');
            }
        ])
            ->withCount('tryoutSiswa')
            ->latest('updated_at')
            ->get();

        // Get recent activity
        $recentActivity = TryoutSiswa::with(['user', 'tugas'])
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'tryouts', 'recentActivity'));
    }
}
