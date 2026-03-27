<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institusi;
use App\Models\Sesi;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningContentController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'courses');
        $institusiList = Institusi::orderBy('nama')->get();
        $tugasList = Tugas::orderBy('judul')->get();

        $courseQuery = Tugas::with(['institusi', 'sesi'])->latest('updated_at');

        if ($request->filled('course_search')) {
            $courseQuery->where('judul', 'like', '%' . $request->course_search . '%');
        }

        if ($request->filled('course_tipe')) {
            $courseQuery->where('tipe', $request->course_tipe);
        }

        if ($request->filled('course_status')) {
            $courseQuery->where('status', $request->course_status);
        }

        if ($request->filled('course_institusi_id')) {
            $courseQuery->where('institusi_id', $request->course_institusi_id);
        }

        $courses = $courseQuery->paginate(12, ['*'], 'courses_page')->appends($request->query());

        $pageQuery = Sesi::with('tugas')->latest('updated_at');

        if ($request->filled('page_search')) {
            $pageQuery->where('nama', 'like', '%' . $request->page_search . '%');
        }

        if ($request->filled('page_tugas_id')) {
            $pageQuery->where('tugas_id', $request->page_tugas_id);
        }

        $pages = $pageQuery->paginate(12, ['*'], 'pages_page')->appends($request->query());

        $assignmentQuery = Tugas::with(['institusi', 'sesi'])->where('tipe', 'latihan')->latest('updated_at');

        if ($request->filled('assignment_search')) {
            $assignmentQuery->where('judul', 'like', '%' . $request->assignment_search . '%');
        }

        if ($request->filled('assignment_status')) {
            $assignmentQuery->where('status', $request->assignment_status);
        }

        if ($request->filled('assignment_institusi_id')) {
            $assignmentQuery->where('institusi_id', $request->assignment_institusi_id);
        }

        $assignments = $assignmentQuery->paginate(12, ['*'], 'assignments_page')->appends($request->query());

        $pathQuery = Tugas::with(['institusi', 'sesi'])->latest('updated_at');

        if ($request->filled('path_institusi_id')) {
            $pathQuery->where('institusi_id', $request->path_institusi_id);
        }

        if ($request->filled('path_search')) {
            $pathQuery->where('judul', 'like', '%' . $request->path_search . '%');
        }

        $paths = $pathQuery->paginate(12, ['*'], 'paths_page')->appends($request->query());

        $editPage = null;
        if ($request->filled('edit_page_id')) {
            $editPage = Sesi::with('tugas')->find($request->edit_page_id);
        }

        return view('admin.learning-content.index', compact(
            'tab',
            'institusiList',
            'tugasList',
            'courses',
            'pages',
            'assignments',
            'paths',
            'editPage'
        ));
    }

    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'institusi_id' => 'nullable|exists:institusi,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:quiz,ujian,latihan',
            'waktu_mulai' => 'nullable|date',
            'waktu_selesai' => 'nullable|date|after:waktu_mulai',
            'durasi' => 'nullable|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        try {
            $validated['user_id'] = Auth::id();

            if ($request->hasFile('cover_image')) {
                $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
            }

            $tugas = Tugas::create($validated);

            Sesi::create([
                'tugas_id' => $tugas->id,
                'nama' => 'Sesi 1',
                'jumlah_soal' => 0,
            ]);

            return redirect()->route('admin.learning-content.index', ['tab' => 'courses'])
                ->with('success', 'Course berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan course.');
        }
    }

    public function storePage(Request $request)
    {
        $validated = $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'nama' => 'required|string|max:255',
            'jumlah_soal' => 'nullable|integer|min:0',
        ]);

        try {
            Sesi::create([
                'tugas_id' => $validated['tugas_id'],
                'nama' => $validated['nama'],
                'jumlah_soal' => $validated['jumlah_soal'] ?? 0,
            ]);

            return redirect()->route('admin.learning-content.index', ['tab' => 'pages'])
                ->with('success', 'Page berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan page.');
        }
    }

    public function updatePage(Request $request, Sesi $sesi)
    {
        $validated = $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'nama' => 'required|string|max:255',
            'jumlah_soal' => 'nullable|integer|min:0',
        ]);

        try {
            $sesi->update([
                'tugas_id' => $validated['tugas_id'],
                'nama' => $validated['nama'],
                'jumlah_soal' => $validated['jumlah_soal'] ?? 0,
            ]);

            return redirect()->route('admin.learning-content.index', ['tab' => 'pages'])
                ->with('success', 'Page berhasil diperbarui.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui page.');
        }
    }

    public function destroyPage(Sesi $sesi)
    {
        try {
            $sesi->delete();
            return redirect()->route('admin.learning-content.index', ['tab' => 'pages'])
                ->with('success', 'Page berhasil dihapus.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->back()->with('error', 'Gagal menghapus page.');
        }
    }
}
