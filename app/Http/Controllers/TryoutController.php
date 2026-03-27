<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\Sesi;
use App\Models\Soal;
use App\Models\Jawaban;
use App\Models\Pengumpulan;
use App\Models\TryoutSiswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class TryoutController extends Controller
{
    /**
     * Display list of available tryouts
     */
    public function index()
    {
        $cacheStore = Cache::store(config('cache.default') === 'redis' ? 'redis' : config('cache.default'));
        $tryouts = $cacheStore->remember('tryouts.active', 300, function () {
            return Tugas::with(['institusi'])
                ->withSum('sesi', 'jumlah_soal')
                ->where('status', true)
                ->where('tipe', 'latihan')
                ->get();
        });

        // Get user's ongoing tryouts
        $ongoingTryouts = TryoutSiswa::where('user_id', auth()->id())
            ->where('status', 'sedang_mengerjakan')
            ->with([
                'tugas' => function ($query) {
                    $query->withSum('sesi', 'jumlah_soal');
                }
            ])
            ->withCount('pengumpulan')
            ->get();

        $tryoutGroups = $tryouts->groupBy('tipe');

        return view('tryout.index', compact('tryoutGroups', 'ongoingTryouts'));
    }

    /**
     * Display tryout cover/landing page
     */
    public function cover(Tugas $tugas)
    {
        if ($tugas->tipe !== 'latihan') {
            return redirect()->route('tryout.index')->with('error', 'Akses tryout non-latihan sedang dikunci.');
        }
        $cacheStore = Cache::store(config('cache.default') === 'redis' ? 'redis' : config('cache.default'));
        $cachedTugas = $cacheStore->remember('tryout.cover.' . $tugas->id, 300, function () use ($tugas) {
            return Tugas::with(['institusi'])
                ->withSum('sesi', 'jumlah_soal')
                ->find($tugas->id);
        });
        if ($cachedTugas) {
            $tugas = $cachedTugas;
        } else {
            $tugas->load(['institusi']);
            $tugas->loadSum('sesi', 'jumlah_soal');
        }

        // Count total questions
        $totalSoal = $tugas->sesi_sum_jumlah_soal ?? 0;

        // Get user history
        $history = TryoutSiswa::where('tugas_id', $tugas->id)
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tryout.cover', compact('tugas', 'totalSoal', 'history'));
    }

    /**
     * Start a new tryout session
     */
    public function start(Tugas $tugas)
    {
        if ($tugas->tipe !== 'latihan') {
            return redirect()->route('tryout.index')->with('error', 'Akses tryout non-latihan sedang dikunci.');
        }
        // Check if user already has an ongoing tryout for this tugas
        $existing = TryoutSiswa::where('tugas_id', $tugas->id)
            ->where('user_id', auth()->id())
            ->where('status', 'sedang_mengerjakan')
            ->first();

        if ($existing) {
            return redirect()->route('tryout.show', $existing->id);
        }

        $sessionToken = bin2hex(random_bytes(32));
        $state = [
            'current_question' => 1,
            'last_answer_at' => null,
        ];
        $stateValidator = validator($state, [
            'current_question' => 'required|integer|min:1',
            'last_answer_at' => 'nullable|date',
        ]);
        if ($stateValidator->fails()) {
            $state = [
                'current_question' => 1,
                'last_answer_at' => null,
            ];
        }

        $tryoutSiswa = TryoutSiswa::create([
            'tugas_id' => $tugas->id,
            'user_id' => auth()->id(),
            'waktu_mulai' => now(),
            'sisa_waktu' => $tugas->durasi * 60, // Convert minutes to seconds
            'status' => 'sedang_mengerjakan',
            'session_token' => $sessionToken,
            'last_activity' => now(),
            'state' => $state,
        ]);

        return redirect()->route('tryout.show', $tryoutSiswa->id);
    }

    /**
     * Show tryout exam interface
     */
    public function show(TryoutSiswa $tryoutSiswa, Request $request)
    {
        // SECURITY: Check if tryout belongs to current user (BUG-002 FIX)
        if ($tryoutSiswa->user_id !== auth()->id()) {
            abort(403, 'Unauthorized: Tryout ini bukan milik Anda.');
        }

        // SECURITY: Check status - only allow 'sedang_mengerjakan'
        if ($tryoutSiswa->status !== 'sedang_mengerjakan') {
            return redirect()->route('tryout.result', $tryoutSiswa->id)
                ->with('info', 'Tryout ini sudah selesai.');
        }

        $cacheStore = Cache::store(config('cache.default') === 'redis' ? 'redis' : config('cache.default'));
        $tugas = $cacheStore->remember('tryout.show.' . $tryoutSiswa->tugas_id, 300, function () use ($tryoutSiswa) {
            return Tugas::with(['sesi.soal.jawaban'])->find($tryoutSiswa->tugas_id);
        });
        if (!$tugas) {
            $tugas = $tryoutSiswa->tugas()->with(['sesi.soal.jawaban'])->first();
        }
        if (!$tugas || $tugas->tipe !== 'latihan') {
            return redirect()->route('tryout.index')->with('error', 'Akses tryout non-latihan sedang dikunci.');
        }

        // SERVER-SIDE TIMER: Gunakan sisa_waktu yang terakhir kali disimpan di database
        // Fitur "Continue" tidak boleh menghitung ulang dari waktu mulai karena User mungkin menjeda ujian.
        $sisaWaktuServer = $tryoutSiswa->sisa_waktu;

        // Auto-finish if time expired
        if ($sisaWaktuServer <= 0) {
            return redirect()->route('tryout.finish', $tryoutSiswa->id)
                ->with('warning', 'Waktu habis!');
        }

        if (!$tryoutSiswa->session_token) {
            $tryoutSiswa->session_token = bin2hex(random_bytes(32));
        }

        $state = $tryoutSiswa->state;
        if (!is_array($state)) {
            $state = [];
        }
        $state['current_question'] = (int) $request->get('nomor', 1);

        // Update sisa_waktu and last_activity
        $tryoutSiswa->update([
            'sisa_waktu' => $sisaWaktuServer,
            'last_activity' => now(),
            'session_token' => $tryoutSiswa->session_token,
            'state' => $state,
        ]);

        $sesi = $tugas->sesi->first();

        // Get current soal number
        $currentNumber = $request->get('nomor', 1);
        $soalList = $sesi ? $sesi->soal : collect();
        $soal = $soalList->firstWhere('urutan', (int) $currentNumber);

        if (!$soal) {
            $soal = $soalList->first();
            $currentNumber = $soal ? $soal->urutan : 1;
        }

        // Get user's answers for this tryout
        // For multiple answer questions, we need to get all answers (array)
        $userAnswers = [];
        $pengumpulanData = Pengumpulan::where('tryout_siswa_id', $tryoutSiswa->id)->get();
        $soalCorrectCounts = $sesi ? $sesi->soal->mapWithKeys(function ($soal) {
            return [$soal->id => $soal->jawaban->where('is_correct', true)->count()];
        }) : collect();

        foreach ($pengumpulanData as $p) {
            if (isset($userAnswers[$p->soal_id])) {
                // If already exists, convert to array or add to array
                if (!is_array($userAnswers[$p->soal_id])) {
                    $userAnswers[$p->soal_id] = [$userAnswers[$p->soal_id]];
                }
                $userAnswers[$p->soal_id][] = $p->jawaban_id;
            } else {
                $correctCount = $soalCorrectCounts[$p->soal_id] ?? 1;
                if ($correctCount > 1) {
                    $userAnswers[$p->soal_id] = [$p->jawaban_id];
                } else {
                    $userAnswers[$p->soal_id] = $p->jawaban_id;
                }
            }
        }

        return view('tryout.show', compact('tryoutSiswa', 'tugas', 'sesi', 'soal', 'currentNumber', 'userAnswers'));
    }

    /**
     * Save student answer
     */
    public function saveAnswer(Request $request, TryoutSiswa $tryoutSiswa)
    {
        // SECURITY: Ensure this session belongs to the authenticated user
        if ($tryoutSiswa->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'soal_id' => 'nullable|exists:soal,id',
            'jawaban_id' => 'nullable|exists:jawaban,id',
            'jawaban_ids' => 'nullable|array', // For multiple answer
            'jawaban_ids.*' => 'exists:jawaban,id',
            'jawaban_essay' => 'nullable|string',
            'sisa_waktu' => 'required|integer',
            'session_token' => 'required|string',
        ]);

        if ($tryoutSiswa->session_token && $validated['session_token'] !== $tryoutSiswa->session_token) {
            return response()->json(['success' => false], 403);
        }

        // Update remaining time
        $tryoutSiswa->update(['sisa_waktu' => $validated['sisa_waktu']]);

        // If only updating time (no soal_id), return early
        if (!isset($validated['soal_id'])) {
            $state = $tryoutSiswa->state ?? [];
            $state['last_ping_at'] = now()->toISOString();
            $tryoutSiswa->update([
                'last_activity' => now(),
                'state' => $state,
            ]);

            return response()->json(['success' => true]);
        }

        // Handle multiple answers (checkbox)
        if (isset($validated['jawaban_ids']) && is_array($validated['jawaban_ids'])) {
            // Delete existing answers for this soal
            Pengumpulan::where('tryout_siswa_id', $tryoutSiswa->id)
                ->where('soal_id', $validated['soal_id'])
                ->delete();

            // Insert new answers
            foreach ($validated['jawaban_ids'] as $jawabanId) {
                Pengumpulan::create([
                    'tugas_id' => $tryoutSiswa->tugas_id,
                    'user_id' => $tryoutSiswa->user_id,
                    'tryout_siswa_id' => $tryoutSiswa->id,
                    'soal_id' => $validated['soal_id'],
                    'jawaban_id' => $jawabanId,
                    'jawaban_essay' => null,
                ]);
            }

            $state = $tryoutSiswa->state;
            if (!is_array($state)) {
                $state = [];
            }
            $state['last_answer_at'] = now()->toISOString();
            $state['last_question'] = (int) $validated['soal_id'];
            $tryoutSiswa->update([
                'last_activity' => now(),
                'state' => $state,
            ]);

            return response()->json(['success' => true, 'type' => 'multiple']);
        }

        // Handle single answer (radio) or essay
        $pengumpulan = Pengumpulan::where('tryout_siswa_id', $tryoutSiswa->id)
            ->where('soal_id', $validated['soal_id'])
            ->first();

        $data = [
            'tugas_id' => $tryoutSiswa->tugas_id,
            'user_id' => $tryoutSiswa->user_id,
            'tryout_siswa_id' => $tryoutSiswa->id,
            'soal_id' => $validated['soal_id'],
            'jawaban_id' => $validated['jawaban_id'] ?? null,
            'jawaban_essay' => $validated['jawaban_essay'] ?? null,
        ];

        if ($pengumpulan) {
            $pengumpulan->update($data);
        } else {
            Pengumpulan::create($data);
        }

        $state = $tryoutSiswa->state;
        if (!is_array($state)) {
            $state = [];
        }
        $state['last_answer_at'] = now()->toISOString();
        $state['last_question'] = (int) $validated['soal_id'];
        $tryoutSiswa->update([
            'last_activity' => now(),
            'state' => $state,
        ]);

        return response()->json(['success' => true, 'type' => 'single']);
    }

    public function heartbeat(Request $request, TryoutSiswa $tryoutSiswa)
    {
        // SECURITY: Ensure this session belongs to the authenticated user
        if ($tryoutSiswa->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'current_question' => 'nullable|integer',
            'session_token' => 'required|string',
        ]);

        if ($tryoutSiswa->session_token && $validated['session_token'] !== $tryoutSiswa->session_token) {
            return response()->json(['success' => false], 403);
        }

        $state = $tryoutSiswa->state;
        if (!is_array($state)) {
            $state = [];
        }
        if (isset($validated['current_question'])) {
            $state['current_question'] = (int) $validated['current_question'];
        }
        $state['last_ping_at'] = now()->toISOString();

        $tryoutSiswa->update([
            'last_activity' => now(),
            'state' => $state,
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Finish tryout and calculate score
     */
    public function finish(TryoutSiswa $tryoutSiswa, Request $request)
    {
        // SECURITY: Ensure this session belongs to the authenticated user
        if ($tryoutSiswa->user_id !== auth()->id()) {
            abort(403, 'Unauthorized: Tryout ini bukan milik Anda.');
        }

        if ($tryoutSiswa->status != 'sedang_mengerjakan') {
            return redirect()->route('tryout.result', $tryoutSiswa->id);
        }

        // Check for violation flag
        if ($request->has('violation_flag') && $request->violation_flag == 1) {
            $tryoutSiswa->update([
                'waktu_selesai' => now(),
                'total_nilai' => 0,
                'status' => 'diskualifikasi',
            ]);
            return redirect()->route('tryout.result', $tryoutSiswa->id);
        }


        $totalPoin = 0;
        $poinDidapat = 0;

        $tugas = $tryoutSiswa->tugas()->with('sesi.soal.jawaban')->first();
        if (!$tugas || $tugas->tipe !== 'latihan') {
            return redirect()->route('tryout.index')->with('error', 'Akses tryout non-latihan sedang dikunci.');
        }
        $pengumpulanBySoal = Pengumpulan::where('tryout_siswa_id', $tryoutSiswa->id)
            ->get()
            ->groupBy('soal_id');

        $totalSoalCount = 0;
        $jawabanBenarCount = 0;
        foreach ($tugas->sesi as $sesi) {
            foreach ($sesi->soal as $soal) {
                $totalPoin += $soal->poin;
                $totalSoalCount++;

                $correctAnswers = $soal->jawaban->where('is_correct', true)->pluck('id')->values()->toArray();
                $studentAnswers = ($pengumpulanBySoal->get($soal->id, collect()))
                    ->pluck('jawaban_id')
                    ->filter()
                    ->values()
                    ->toArray();

                if (count($correctAnswers) > 1) {
                    sort($correctAnswers);
                    sort($studentAnswers);

                    if ($correctAnswers === $studentAnswers) {
                        $poinDidapat += $soal->poin;
                        $jawabanBenarCount++;
                        $nilaiPerJawaban = count($studentAnswers) > 0 ? ($soal->poin / count($studentAnswers)) : 0;
                        foreach ($pengumpulanBySoal->get($soal->id, collect()) as $pengumpulan) {
                            $pengumpulan->update(['nilai' => $nilaiPerJawaban]);
                        }
                    } else {
                        foreach ($pengumpulanBySoal->get($soal->id, collect()) as $pengumpulan) {
                            $pengumpulan->update(['nilai' => 0]);
                        }
                    }
                } else {
                    $pengumpulan = $pengumpulanBySoal->get($soal->id, collect())->first();
                    if ($pengumpulan && $pengumpulan->jawaban_id) {
                        $jawaban = $soal->jawaban->firstWhere('id', $pengumpulan->jawaban_id);
                        if ($jawaban && $jawaban->is_correct) {
                            $poinDidapat += $soal->poin;
                            $jawabanBenarCount++;
                            $pengumpulan->update(['nilai' => $soal->poin]);
                        } else {
                            $pengumpulan->update(['nilai' => 0]);
                        }
                    }
                }
            }
        }

        $nilaiAkhir = ($totalSoalCount > 0) ? round(($jawabanBenarCount / $totalSoalCount) * 1000) : 0;

        // Update tryout status
        $status = $tryoutSiswa->sisa_waktu <= 0 ? 'timeout' : 'selesai';

        $tryoutSiswa->update([
            'waktu_selesai' => now(),
            'total_nilai' => $nilaiAkhir,
            'status' => $status,
        ]);

        return redirect()->route('tryout.result', $tryoutSiswa->id);
    }

    /**
     * Display tryout result
     */
    public function result(TryoutSiswa $tryoutSiswa)
    {
        // SECURITY: Ensure this result belongs to the authenticated user
        if ($tryoutSiswa->user_id !== auth()->id()) {
            abort(403, 'Unauthorized: Tryout ini bukan milik Anda.');
        }

        $tugas = $tryoutSiswa->tugas()->with(['sesi.soal.jawaban'])->first();
        if (!$tugas || $tugas->tipe !== 'latihan') {
            return redirect()->route('tryout.index')->with('error', 'Akses tryout non-latihan sedang dikunci.');
        }
        $pengumpulanBySoal = Pengumpulan::where('tryout_siswa_id', $tryoutSiswa->id)
            ->with('jawaban')
            ->get()
            ->groupBy('soal_id');

        // Get all student answers with details
        $results = [];
        foreach ($tugas->sesi as $sesi) {
            foreach ($sesi->soal as $soal) {
                $correctAnswers = $soal->jawaban->where('is_correct', true);
                $correctAnswerIds = $correctAnswers->pluck('id')->toArray();

                $pengumpulanRecords = $pengumpulanBySoal->get($soal->id, collect());
                $studentAnswerIds = $pengumpulanRecords->pluck('jawaban_id')->filter()->toArray();

                // Determine if answer is correct
                $isCorrect = false;
                $jawabanSiswa = null;

                if ($soal->tipe == 'pilihan_ganda') {
                    if (count($correctAnswerIds) > 1) {
                        // Multiple answer - must match exactly
                        sort($correctAnswerIds);
                        sort($studentAnswerIds);
                        $isCorrect = $correctAnswerIds === $studentAnswerIds;

                        // Display all selected answers
                        $jawabanSiswa = $pengumpulanRecords->pluck('jawaban.konten')->filter()->implode(', ');
                    } else {
                        // Single answer
                        $pengumpulan = $pengumpulanRecords->first();
                        if ($pengumpulan && $pengumpulan->jawaban) {
                            $isCorrect = $pengumpulan->jawaban->is_correct;
                            $jawabanSiswa = $pengumpulan->jawaban->konten;
                        }
                    }
                } else {
                    // Essay
                    $pengumpulan = $pengumpulanRecords->first();
                    $jawabanSiswa = $pengumpulan ? $pengumpulan->jawaban_essay : null;
                }

                // Get correct answer display
                $jawabanBenar = count($correctAnswers) > 1
                    ? $correctAnswers->pluck('konten')->implode(', ')
                    : $correctAnswers->first();

                // ── Pembahasan Data (new) ──
                $pembahasanData = [
                    'global'           => $soal->pembahasan,
                    'per_opsi'         => [],
                    'jawaban_user_ids' => $studentAnswerIds,
                    'jawaban_benar_ids'=> $correctAnswerIds,
                ];

                foreach ($soal->jawaban as $jwb) {
                    $pembahasanData['per_opsi'][] = [
                        'id'         => $jwb->id,
                        'konten'     => $jwb->konten,
                        'is_correct' => (bool) $jwb->is_correct,
                        'pembahasan' => $jwb->pembahasan,
                        'dipilih'    => in_array($jwb->id, $studentAnswerIds),
                    ];
                }

                $results[] = [
                    'nomor'         => $soal->urutan,
                    'soal'          => $soal,
                    'jawaban_siswa' => $jawabanSiswa ?: 'Tidak dijawab',
                    'jawaban_benar' => $jawabanBenar,
                    'is_correct'    => $isCorrect,
                    'poin'          => $pengumpulanRecords->sum('nilai'),
                    'pembahasan'    => $pembahasanData,
                ];
            }
        }

        // Calculate statistics
        $totalSoal = count($results);
        $benarCount = collect($results)->where('is_correct', true)->count();
        $salahCount = $totalSoal - $benarCount;

        // Calculate per-materi scores (REAL DATA, not placeholder)
        $materiScores = [];
        foreach ($tugas->sesi as $sesi) {
            // Extract materi name from sesi name (e.g., "Sesi 1 - PAI" -> "PAI")
            $materiNama = trim(explode('-', $sesi->nama)[1] ?? $sesi->nama);

            // Count questions for this sesi/materi
            $totalSoalMateri = $sesi->soal->count();

            // Count correct answers for this sesi/materi
            $benarMateri = 0;
            $totalPoinMateri = 0;
            $poinDidapatMateri = 0;

            foreach ($sesi->soal as $soal) {
                // Find this soal's result
                $soalResult = collect($results)->firstWhere('nomor', $soal->urutan);
                if ($soalResult && $soalResult['is_correct']) {
                    $benarMateri++;
                    $poinDidapatMateri += $soalResult['poin'];
                }
            }

            $percentageMateri = $totalSoalMateri > 0 ? ($benarMateri / $totalSoalMateri) * 100 : 0;
            $utbkScoreMateri = $totalSoalMateri > 0 ? ($benarMateri / $totalSoalMateri) * 1000 : 0;

            $materiScores[] = [
                'kode' => strtoupper(substr($materiNama, 0, 3)), // First 3 chars as code
                'nama' => $materiNama,
                'skor' => round($utbkScoreMateri),
                'percent' => round($percentageMateri),
                'benar' => $benarMateri,
                'total' => $totalSoalMateri,
            ];
        }

        return view('tryout.result', compact(
            'tryoutSiswa', 'tugas', 'results',
            'totalSoal', 'benarCount', 'salahCount', 'materiScores'
        ));
    }
}
