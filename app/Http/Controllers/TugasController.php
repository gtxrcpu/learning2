<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tugas = \App\Models\Tugas::with(['institusi', 'user', 'sesi'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('tugas.index', compact('tugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $institusi = \App\Models\Institusi::where('status', true)->get();
        return view('tugas.create', compact('institusi'));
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
        ]);

        $validated['user_id'] = Auth::id();
        $validated['tipe'] = 'latihan';

        $tugas = \App\Models\Tugas::create($validated);

        // Create default sesi
        \App\Models\Sesi::create([
            'tugas_id' => $tugas->id,
            'nama' => 'Sesi 1',
            'jumlah_soal' => 0,
        ]);

        return redirect()->route('tugas.show', $tugas->id)
            ->with('success', 'Tugas berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tugas = \App\Models\Tugas::with(['institusi', 'sesi.soal', 'pengumpulan.user'])
            ->findOrFail($id);

        return view('tugas.show', compact('tugas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tugas = \App\Models\Tugas::findOrFail($id);
        $institusi = \App\Models\Institusi::where('status', true)->get();

        return view('tugas.edit', compact('tugas', 'institusi'));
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
        ]);

        $tugas = \App\Models\Tugas::findOrFail($id);
        $validated['tipe'] = 'latihan';
        $tugas->update($validated);

        return redirect()->route('tugas.show', $tugas->id)
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tugas = \App\Models\Tugas::findOrFail($id);
        $tugas->delete();

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }
}
