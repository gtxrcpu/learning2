<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Institusi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tugas = Tugas::with(['institusi', 'user', 'sesi'])
            ->latest()
            ->paginate(12);

        return view('admin.tugas.index', compact('tugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $institusi = Institusi::where('status', true)->get();
        return view('admin.tugas.create', compact('institusi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'institusi_id' => 'nullable|exists:institusi,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:latihan',
            'waktu_mulai' => 'nullable|date',
            'waktu_selesai' => 'nullable|date|after:waktu_mulai',
            'durasi' => 'nullable|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['tipe'] = 'latihan';

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $tugas = Tugas::create($validated);

        // Create default sesi
        \App\Models\Sesi::create([
            'tugas_id' => $tugas->id,
            'nama' => 'Sesi 1',
            'jumlah_soal' => 0,
        ]);

        return redirect()->route('admin.tugas.edit', $tugas->id)
            ->with('success', 'Tugas berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tugas = Tugas::with(['institusi', 'sesi.soal', 'pengumpulan.user'])
            ->findOrFail($id);

        return view('admin.tugas.show', compact('tugas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tugas = Tugas::with('sesi.soal')->findOrFail($id);
        $institusi = Institusi::where('status', true)->get();

        return view('admin.tugas.edit', compact('tugas', 'institusi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'institusi_id' => 'nullable|exists:institusi,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:latihan',
            'waktu_mulai' => 'nullable|date',
            'waktu_selesai' => 'nullable|date|after:waktu_mulai',
            'durasi' => 'nullable|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $tugas = Tugas::findOrFail($id);
        $validated['tipe'] = 'latihan';

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old cover image if exists
            if ($tugas->cover_image && Storage::disk('public')->exists($tugas->cover_image)) {
                Storage::disk('public')->delete($tugas->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $tugas->update($validated);

        return redirect()->route('admin.tugas.edit', $tugas->id)
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tugas = Tugas::findOrFail($id);

        // Delete cover image if exists
        if ($tugas->cover_image && Storage::disk('public')->exists($tugas->cover_image)) {
            Storage::disk('public')->delete($tugas->cover_image);
        }

        $tugas->delete();

        return redirect()->route('admin.tugas.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }

    /**
     * Delete cover image
     */
    public function deleteCover(string $id)
    {
        $tugas = Tugas::findOrFail($id);

        if ($tugas->cover_image && Storage::disk('public')->exists($tugas->cover_image)) {
            Storage::disk('public')->delete($tugas->cover_image);
            $tugas->update(['cover_image' => null]);

            return response()->json(['success' => true, 'message' => 'Cover image berhasil dihapus!']);
        }

        return response()->json(['success' => false, 'message' => 'Cover image tidak ditemukan!'], 404);
    }
}
