<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $sesiId = $request->get('sesi_id');
        $sesi = \App\Models\Sesi::with(['soal', 'tugas'])->findOrFail($sesiId);

        // Get last urutan number
        $lastUrutan = $sesi->soal()->max('urutan') ?? 0;

        return view('soal.create', compact('sesi', 'lastUrutan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sesi_id' => 'required|exists:sesi,id',
            'tipe' => 'required|in:pilihan_ganda,essay',
            'konten' => 'required',
            'poin' => 'required|integer|min:1',
            'urutan' => 'required|integer',
            'jawaban' => 'required_if:tipe,pilihan_ganda|array|min:2',
            'jawaban.*.konten' => 'required_if:tipe,pilihan_ganda',
            'jawaban.*.is_correct' => 'nullable|boolean',
        ]);

        // Create soal
        $soal = \App\Models\Soal::create([
            'sesi_id' => $validated['sesi_id'],
            'tipe' => $validated['tipe'],
            'konten' => $validated['konten'],
            'poin' => $validated['poin'],
            'urutan' => $validated['urutan'],
        ]);

        // Create jawaban for pilihan ganda
        if ($validated['tipe'] == 'pilihan_ganda' && isset($validated['jawaban'])) {
            foreach ($validated['jawaban'] as $jawaban) {
                \App\Models\Jawaban::create([
                    'soal_id' => $soal->id,
                    'konten' => $jawaban['konten'],
                    'is_correct' => isset($jawaban['is_correct']) ? true : false,
                ]);
            }
        }

        // Update jumlah soal in sesi
        $sesi = \App\Models\Sesi::find($validated['sesi_id']);
        $sesi->jumlah_soal = $sesi->soal()->count();
        $sesi->save();

        return redirect()->route('soal.edit', $soal->id)
            ->with('success', 'Soal berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $soal = \App\Models\Soal::with(['sesi.soal', 'sesi.tugas', 'jawaban'])->findOrFail($id);
        $sesi = $soal->sesi;

        return view('soal.edit', compact('soal', 'sesi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'tipe' => 'required|in:pilihan_ganda,essay',
            'konten' => 'required',
            'poin' => 'required|integer|min:1',
            'jawaban' => 'required_if:tipe,pilihan_ganda|array|min:2',
            'jawaban.*.id' => 'nullable|exists:jawaban,id',
            'jawaban.*.konten' => 'required_if:tipe,pilihan_ganda',
            'jawaban.*.is_correct' => 'nullable|boolean',
        ]);

        $soal = \App\Models\Soal::findOrFail($id);

        // Update soal
        $soal->update([
            'tipe' => $validated['tipe'],
            'konten' => $validated['konten'],
            'poin' => $validated['poin'],
        ]);

        // Update jawaban for pilihan ganda
        if ($validated['tipe'] == 'pilihan_ganda' && isset($validated['jawaban'])) {
            // Delete existing jawaban
            $soal->jawaban()->delete();

            // Create new jawaban
            foreach ($validated['jawaban'] as $jawaban) {
                \App\Models\Jawaban::create([
                    'soal_id' => $soal->id,
                    'konten' => $jawaban['konten'],
                    'is_correct' => isset($jawaban['is_correct']) ? true : false,
                ]);
            }
        }

        return redirect()->route('soal.edit', $soal->id)
            ->with('success', 'Soal berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $soal = \App\Models\Soal::findOrFail($id);
        $sesiId = $soal->sesi_id;

        $soal->delete();

        // Update jumlah soal in sesi
        $sesi = \App\Models\Sesi::find($sesiId);
        $sesi->jumlah_soal = $sesi->soal()->count();
        $sesi->save();

        return redirect()->back()
            ->with('success', 'Soal berhasil dihapus!');
    }
}
