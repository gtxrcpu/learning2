<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institusi;
use App\Models\Tugas;
use App\Models\TryoutSiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'learners');
        $tugasList = Tugas::orderBy('judul')->get();
        $userList = User::orderBy('name')->get();
        $institusiList = Institusi::orderBy('nama')->get();

        $learnerQuery = TryoutSiswa::with(['user', 'tugas'])->latest('updated_at');

        if ($request->filled('tugas_id')) {
            $learnerQuery->where('tugas_id', $request->tugas_id);
        }

        if ($request->filled('user_id')) {
            $learnerQuery->where('user_id', $request->user_id);
        }

        if ($request->filled('status')) {
            $learnerQuery->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $learnerQuery->whereDate('waktu_mulai', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $learnerQuery->whereDate('waktu_mulai', '<=', $request->to_date);
        }

        $learnerReports = $learnerQuery->paginate(15, ['*'], 'learners_page')->appends($request->query());

        $leaderboards = TryoutSiswa::select('user_id', DB::raw('AVG(total_nilai) as avg_score'), DB::raw('COUNT(*) as total_attempts'))
            ->where('status', 'selesai')
            ->whereNotNull('total_nilai')
            ->groupBy('user_id')
            ->with('user')
            ->orderByDesc('avg_score')
            ->take(10)
            ->get();

        $usersQuery = User::with('institusi');

        if ($request->filled('role')) {
            $usersQuery->where('role', $request->role);
        }

        if ($request->filled('user_status')) {
            $usersQuery->where('status', $request->user_status);
        }

        if ($request->filled('user_search')) {
            $keyword = $request->user_search;
            $usersQuery->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $users = $usersQuery->orderBy('name')->paginate(15, ['*'], 'users_page')->appends($request->query());

        $editLearner = null;
        if ($request->filled('edit_learner_id')) {
            $editLearner = TryoutSiswa::with(['user', 'tugas'])->find($request->edit_learner_id);
        }

        $editUser = null;
        if ($request->filled('edit_user_id')) {
            $editUser = User::find($request->edit_user_id);
        }

        $uploadLogs = collect();
        if ($tab === 'uploads') {
            $logPath = storage_path('logs/laravel.log');
            if (File::exists($logPath)) {
                $lines = explode("\n", File::get($logPath));
                $entries = [];
                foreach ($lines as $line) {
                    if (str_contains($line, '[BulkUpload]')) {
                        $date = null;
                        if (preg_match('/\\[(\\d{4}-\\d{2}-\\d{2} \\d{2}:\\d{2}:\\d{2})\\]/', $line, $m)) {
                            $date = $m[1];
                        }
                        $sesiId = null;
                        if (preg_match('/sesi_id\"\\s*:\\s*(\\d+)/', $line, $m)) {
                            $sesiId = (int) $m[1];
                        }
                        $count = null;
                        if (preg_match('/count\"\\s*:\\s*(\\d+)/', $line, $m)) {
                            $count = (int) $m[1];
                        }
                        $path = null;
                        if (preg_match('/path\"\\s*:\\s*\"([^\"]+)\"/', $line, $m)) {
                            $path = $m[1];
                        }
                        $entries[] = [
                            'raw' => $line,
                            'date' => $date,
                            'sesi_id' => $sesiId,
                            'count' => $count,
                            'path' => $path,
                        ];
                    }
                }
                $uploadLogs = collect($entries);
                if ($request->filled('log_sesi_id')) {
                    $uploadLogs = $uploadLogs->where('sesi_id', (int) $request->log_sesi_id);
                }
                if ($request->filled('log_from_date')) {
                    $uploadLogs = $uploadLogs->filter(function ($e) use ($request) {
                        return $e['date'] && $e['date'] >= $request->log_from_date . ' 00:00:00';
                    });
                }
                if ($request->filled('log_to_date')) {
                    $uploadLogs = $uploadLogs->filter(function ($e) use ($request) {
                        return $e['date'] && $e['date'] <= $request->log_to_date . ' 23:59:59';
                    });
                }
                $uploadLogs = $uploadLogs->values();
            }
        }

        return view('admin.reports.index', compact(
            'tab',
            'tugasList',
            'userList',
            'institusiList',
            'learnerReports',
            'leaderboards',
            'users',
            'editLearner',
            'editUser',
            'uploadLogs',
        ));
    }

    public function storeLearner(Request $request)
    {
        $validated = $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:sedang_mengerjakan,selesai',
            'waktu_mulai' => 'nullable|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
            'sisa_waktu' => 'nullable|integer|min:0',
            'total_nilai' => 'nullable|numeric|min:0|max:100',
        ]);

        try {
            TryoutSiswa::create($validated);
            return redirect()->route('admin.reports.index', ['tab' => 'learners'])
                ->with('success', 'Data laporan berhasil ditambahkan!');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data laporan.');
        }
    }

    public function updateLearner(Request $request, TryoutSiswa $tryoutSiswa)
    {
        $validated = $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:sedang_mengerjakan,selesai',
            'waktu_mulai' => 'nullable|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
            'sisa_waktu' => 'nullable|integer|min:0',
            'total_nilai' => 'nullable|numeric|min:0|max:100',
        ]);

        try {
            $tryoutSiswa->update($validated);
            return redirect()->route('admin.reports.index', ['tab' => 'learners'])
                ->with('success', 'Data laporan berhasil diperbarui!');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data laporan.');
        }
    }

    public function destroyLearner(TryoutSiswa $tryoutSiswa)
    {
        try {
            $tryoutSiswa->delete();
            return redirect()->route('admin.reports.index', ['tab' => 'learners'])
                ->with('success', 'Data laporan berhasil dihapus!');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->with('error', 'Gagal menghapus data laporan.');
        }
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:superadmin,guru,siswa',
            'institusi_id' => 'nullable|exists:institusi,id',
            'status' => 'nullable|boolean',
        ]);

        try {
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'institusi_id' => $validated['institusi_id'] ?? null,
                'status' => $request->boolean('status'),
            ]);

            return redirect()->route('admin.reports.index', ['tab' => 'users'])
                ->with('success', 'User berhasil ditambahkan!');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan user.');
        }
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:superadmin,guru,siswa',
            'institusi_id' => 'nullable|exists:institusi,id',
            'status' => 'nullable|boolean',
        ]);

        try {
            $payload = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'institusi_id' => $validated['institusi_id'] ?? null,
                'status' => $request->boolean('status'),
            ];

            if (!empty($validated['password'])) {
                $payload['password'] = Hash::make($validated['password']);
            }

            $user->update($payload);

            return redirect()->route('admin.reports.index', ['tab' => 'users'])
                ->with('success', 'User berhasil diperbarui!');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui user.');
        }
    }

    public function destroyUser(User $user)
    {
        $currentUser = Auth::user();
        if ($currentUser && $user->id === $currentUser->id) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        try {
            $user->delete();
            return redirect()->route('admin.reports.index', ['tab' => 'users'])
                ->with('success', 'User berhasil dihapus!');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->with('error', 'Gagal menghapus user.');
        }
    }
}
