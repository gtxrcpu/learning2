<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\Tugas;
use App\Models\Sesi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Csv;

class SoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Soal::with(['sesi.tugas', 'jawaban']);

        // Filter by tugas
        if ($request->has('tugas_id') && $request->tugas_id) {
            $query->whereHas('sesi', function ($q) use ($request) {
                $q->where('tugas_id', $request->tugas_id);
            });
        }

        // Filter by sesi
        if ($request->has('sesi_id') && $request->sesi_id) {
            $query->where('sesi_id', $request->sesi_id);
        }

        // Filter by tipe
        if ($request->has('tipe') && $request->tipe) {
            $query->where('tipe', $request->tipe);
        }

        $soal = $query->orderBy('urutan')->paginate(20);

        // Get all tugas for filter dropdown
        $tugasList = Tugas::latest()->get();

        // Get sesi for filter dropdown (based on selected tugas)
        $sesiList = [];
        if ($request->has('tugas_id') && $request->tugas_id) {
            $sesiList = Sesi::where('tugas_id', $request->tugas_id)->get();
        }

        return view('admin.soal.index', compact('soal', 'tugasList', 'sesiList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $sesiId = $request->get('sesi_id');

        if (!$sesiId) {
            return redirect()->route('admin.soal.index')
                ->with('error', 'Silakan pilih Tugas dan Sesi terlebih dahulu!');
        }

        $sesi = Sesi::with(['soal', 'tugas'])->findOrFail($sesiId);

        // Get last urutan number
        $lastUrutan = $sesi->soal()->max('urutan') ?? 0;

        return view('admin.soal.create', compact('sesi', 'lastUrutan'));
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
            'jawaban.*.pembahasan' => 'nullable|string',
            'question_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'kunci_essay' => 'nullable|string',
            'pembahasan' => 'nullable|string',
        ]);

        // Validate at least one correct answer for pilihan_ganda
        if ($validated['tipe'] === 'pilihan_ganda' && isset($validated['jawaban'])) {
            $hasCorrectAnswer = collect($validated['jawaban'])
                ->contains(fn($j) => isset($j['is_correct']) && $j['is_correct'] == '1');

            if (!$hasCorrectAnswer) {
                return back()
                    ->withInput()
                    ->withErrors(['jawaban' => 'Soal pilihan ganda harus memiliki minimal satu jawaban yang benar. Centang kotak di samping opsi yang benar.']);
            }
        }

        // Handle question image upload
        if ($request->hasFile('question_image')) {
            $validated['image_path'] = $request->file('question_image')->store('questions', 'public');
        }

        // Create soal
        $soal = Soal::create([
            'sesi_id' => $validated['sesi_id'],
            'tipe' => $validated['tipe'],
            'konten' => $validated['konten'],
            'poin' => $validated['poin'],
            'urutan' => $validated['urutan'],
            'image_path' => $validated['image_path'] ?? null,
            'kunci_essay' => $validated['kunci_essay'] ?? null,
            'pembahasan' => $validated['pembahasan'] ?? null,
        ]);

        // Create jawaban for pilihan ganda
        if ($validated['tipe'] == 'pilihan_ganda' && isset($validated['jawaban'])) {
            foreach ($validated['jawaban'] as $jawaban) {
                \App\Models\Jawaban::create([
                    'soal_id' => $soal->id,
                    'konten' => $jawaban['konten'],
                    'is_correct' => isset($jawaban['is_correct']) && $jawaban['is_correct'] == '1',
                    'pembahasan' => $jawaban['pembahasan'] ?? null,
                ]);
            }
        }

        // Update jumlah soal in sesi
        $sesi = Sesi::find($validated['sesi_id']);
        $sesi->jumlah_soal = $sesi->soal()->count();
        $sesi->save();

        // JSON response for AJAX requests ("Simpan & Buat Lagi")
        // wantsJson() can fail with multipart/form-data — use explicit header check instead
        $isAjax = $request->ajax()
            || $request->header('X-Requested-With') === 'XMLHttpRequest'
            || $request->header('X-Ajax-Request') === '1';

        if ($isAjax) {
            return response()->json([
                'success' => true,
                'message' => 'Soal berhasil ditambahkan!',
                'soal' => [
                    'id' => $soal->id,
                    'urutan' => $soal->urutan,
                    'konten' => Str::limit(strip_tags($soal->konten), 35),
                    'tipe' => $soal->tipe,
                    'edit_url' => route('admin.soal.edit', $soal->id),
                ],
                'next_urutan' => $soal->urutan + 1,
                'total_soal' => $sesi->jumlah_soal,
            ]);
        }

        // Redirect based on action (normal form submit)
        if ($request->input('save_action') === 'create_another') {
            return redirect()->route('admin.soal.create', ['sesi_id' => $validated['sesi_id']])
                ->with('success', 'Soal disimpan! Silakan buat soal berikutnya.');
        }

        return redirect()->route('admin.tugas.edit', $sesi->tugas_id)
            ->with('success', 'Soal berhasil ditambahkan!');
    }

    /**
     * Show the form for bulk creating resources.
     */
    public function bulkCreate(Request $request)
    {
        $sesiId = $request->get('sesi_id');

        if (!$sesiId) {
            return redirect()->route('admin.tugas.index')
                ->with('error', 'Silakan pilih Sesi terlebih dahulu!');
        }

        $sesi = Sesi::with(['soal', 'tugas'])->findOrFail($sesiId);

        return view('admin.soal.bulk-create', compact('sesi'));
    }

    /**
     * Store bulk created resources in storage.
     */
    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'sesi_id' => 'required|exists:sesi,id',
            'parsed_questions' => 'required|json',
            'backup_path' => 'nullable|string',
        ]);

        $questions = json_decode($validated['parsed_questions'], true);
        $sesi = Sesi::findOrFail($validated['sesi_id']);
        $lastUrutan = $sesi->soal()->max('urutan') ?? 0;
        $successCount = 0;

        foreach ($questions as $q) {
            if (!$q['valid'])
                continue;

            $lastUrutan++;

            $soal = Soal::create([
                'sesi_id' => $validated['sesi_id'],
                'tipe' => 'pilihan_ganda',
                'konten' => $q['text'],
                'poin' => 1,
                'urutan' => $lastUrutan,
            ]);

            // Create jawaban
            foreach ($q['options'] as $index => $optionText) {
                \App\Models\Jawaban::create([
                    'soal_id' => $soal->id,
                    'konten' => $optionText,
                    'is_correct' => $index === $q['answer'],
                ]);
            }

            $successCount++;
        }

        // Update jumlah soal
        $sesi->jumlah_soal = $sesi->soal()->count();
        $sesi->save();

        if (!empty($validated['backup_path'])) {
            Log::info('[BulkUpload] Stored from backup', [
                'path' => $validated['backup_path'],
                'sesi_id' => $sesi->id,
                'count' => $successCount,
            ]);
        }

        return redirect()->route('admin.tugas.edit', $sesi->tugas_id)
            ->with('success', "Berhasil menambahkan {$successCount} soal!");
    }

    /**
     * Validate and preview bulk upload from Excel/CSV
     */
    public function bulkValidate(Request $request)
    {
        $validated = $request->validate([
            'sesi_id' => 'required|exists:sesi,id',
            'file' => 'required|file|mimes:xlsx,csv,txt,docx,doc|max:4096',
        ]);

        $sesi = Sesi::with('soal')->findOrFail($validated['sesi_id']);

        // Backup original file (30-day retention via manual cleanup policy)
        $backupPath = $request->file('file')->store('bulk_soal/' . $sesi->id, 'local');
        Log::info('[BulkUpload] Backup stored', ['path' => $backupPath, 'sesi_id' => $sesi->id]);

        $ext = strtolower($request->file('file')->getClientOriginalExtension());

        // Handle plain text files (can be created from Word)
        if ($ext === 'txt') {
            $content = file_get_contents($request->file('file')->getPathname());
            $lines = explode("\n", $content);

            // Detect delimiter
            $delimiter = strpos($lines[0] ?? '', '|') !== false ? '|' : ',';

            // Parse manually into array format
            $rows = [];
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line))
                    continue;

                $cells = array_map('trim', explode($delimiter, $line));
                $rows[] = array_combine(range('A', chr(65 + count($cells) - 1)), $cells);
            }

            // Create a simple array structure similar to PhpSpreadsheet
            $parsedRows = [];
            foreach ($rows as $index => $row) {
                $parsedRows[$index + 1] = $row;
            }

            $rows = $parsedRows;
        }
        // Handle CSV files
        elseif ($ext === 'csv') {
            $reader = new Csv();

            // Try to detect delimiter by reading first line
            $filePath = $request->file('file')->getPathname();
            $firstLine = fgets(fopen($filePath, 'r'));

            // If contains pipe, use pipe as delimiter (cleaner format)
            if (strpos($firstLine, '|') !== false) {
                $reader->setDelimiter('|');
            } else {
                $reader->setDelimiter(',');
            }

            $reader->setEnclosure('"');
            $reader->setSheetIndex(0);

            try {
                $spreadsheet = $reader->load($request->file('file')->getPathname());
            } catch (\Throwable $e) {
                report($e);
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membaca file CSV. Pastikan format sesuai template.',
                ], 422);
            }

            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);
        }
        // Handle Word documents (.docx, .doc)
        elseif ($ext === 'docx' || $ext === 'doc') {
            try {
                $phpWord = \PhpOffice\PhpWord\IOFactory::load($request->file('file')->getPathname());

                // Extract text from all sections
                $allText = '';
                foreach ($phpWord->getSections() as $section) {
                    foreach ($section->getElements() as $element) {
                        if (method_exists($element, 'getText')) {
                            $allText .= $element->getText() . "\n";
                        } elseif ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                            foreach ($element->getElements() as $textElement) {
                                if (method_exists($textElement, 'getText')) {
                                    $allText .= $textElement->getText();
                                }
                            }
                            $allText .= "\n";
                        }
                    }
                }

                // Parse the extracted text like TXT file
                $lines = explode("\n", $allText);

                // Detect delimiter
                $delimiter = strpos($lines[0] ?? '', '|') !== false ? '|' : ',';

                // Parse manually into array format
                $rows = [];
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (empty($line))
                        continue;

                    $cells = array_map('trim', explode($delimiter, $line));
                    if (count($cells) > 1) { // Only add if has multiple columns
                        $rows[] = array_combine(range('A', chr(65 + count($cells) - 1)), $cells);
                    }
                }

                // Create a simple array structure similar to PhpSpreadsheet
                $parsedRows = [];
                foreach ($rows as $index => $row) {
                    $parsedRows[$index + 1] = $row;
                }

                $rows = $parsedRows;

            } catch (\Throwable $e) {
                report($e);
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membaca file Word. Pastikan format sesuai template dan gunakan pemisah | (pipe).',
                ], 422);
            }
        }
        // Handle Excel files
        else {
            $reader = new Xlsx();

            try {
                $spreadsheet = $reader->load($request->file('file')->getPathname());
            } catch (\Throwable $e) {
                report($e);
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membaca file Excel. Pastikan format sesuai template.',
                ], 422);
            }

            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);
        }

        // Expect header with columns: PERTANYAAN, A, B, C, D, E (optional), KUNCI
        $header = array_map(fn($v) => strtoupper(trim((string) $v)), $rows[1] ?? []);

        // More flexible column detection
        $colIndex = [
            'PERTANYAAN' => array_search('PERTANYAAN', $header, true),
            'A' => array_search('A', $header, true),
            'B' => array_search('B', $header, true),
            'C' => array_search('C', $header, true),
            'D' => array_search('D', $header, true),
            'E' => array_search('E', $header, true),
            'KUNCI' => array_search('KUNCI', $header, true),
        ];

        if ($colIndex['PERTANYAAN'] === false || $colIndex['A'] === false || $colIndex['B'] === false || $colIndex['KUNCI'] === false) {
            return response()->json([
                'success' => false,
                'message' => 'Header file tidak valid. Wajib ada kolom: PERTANYAAN, A, B, KUNCI. Opsional: C, D, E.',
            ], 422);
        }

        $normalize = function ($text) {
            $t = strip_tags((string) $text);
            $t = preg_replace('/\s+/', ' ', $t);
            $t = strtolower(trim($t));
            $t = preg_replace('/[^a-z0-9 ]/i', '', $t);
            return $t;
        };

        $existingNormalized = $sesi->soal->pluck('konten')->map($normalize)->filter()->unique()->toArray();
        $seen = [];
        $items = [];
        $validCount = 0;
        $errorCount = 0;

        $rowNum = 1;
        foreach ($rows as $r) {
            $rowNum++;
            if ($rowNum === 2) {
                continue; // skip header
            }

            // Get question text
            $q = $r[$colIndex['PERTANYAAN']] ?? null;
            if (!$q || !is_string($q) || trim($q) === '') {
                continue; // Skip empty rows
            }

            // Collect options - more tolerant approach
            $opts = [];
            foreach (['A', 'B', 'C', 'D', 'E'] as $k) {
                $idx = $colIndex[$k];
                if ($idx !== false) {
                    $val = $r[$idx] ?? '';
                    // Convert to string and trim
                    $val = trim((string) $val);
                    // Only add non-empty options
                    if ($val !== '') {
                        $opts[] = $val;
                    } else {
                        // If it's A or B (required), add placeholder
                        if ($k === 'A' || $k === 'B') {
                            $opts[] = ''; // Will be caught by validation
                        }
                    }
                }
            }

            // Get answer key
            $kunciIdx = $colIndex['KUNCI'];
            $kunci = $kunciIdx !== false ? strtoupper(trim((string) ($r[$kunciIdx] ?? ''))) : '';
            $answerIndex = strpos('ABCDE', $kunci);

            $errors = [];

            // Validate question text
            if (strlen(trim($q)) < 5) {
                $errors[] = 'Pertanyaan terlalu pendek (minimal 5 karakter)';
            }

            // Validate options
            if (count($opts) < 2) {
                $errors[] = 'Minimal 2 opsi jawaban diperlukan';
            }

            // Check for empty options in the ones that exist
            $emptyOpts = array_filter($opts, fn($o) => trim($o) === '');
            if (count($emptyOpts) > 0) {
                $errors[] = 'Ada opsi jawaban yang kosong';
            }

            // Validate answer key
            if ($answerIndex === false || $answerIndex === null) {
                $errors[] = 'Kunci jawaban harus A, B, C, D, atau E';
            } elseif ($answerIndex >= count($opts)) {
                $errors[] = "Kunci jawaban ($kunci) tidak sesuai dengan jumlah opsi yang ada";
            }

            // Check duplicates
            $norm = $normalize($q);
            if ($norm === '') {
                $errors[] = 'Pertanyaan tidak valid setelah normalisasi';
            } elseif (in_array($norm, $existingNormalized, true)) {
                $errors[] = 'Duplikasi dengan soal yang sudah ada di database';
            } elseif (in_array($norm, $seen, true)) {
                $errors[] = 'Duplikasi dalam file upload';
            }
            $seen[] = $norm;

            $isValid = count($errors) === 0;
            if ($isValid) {
                $validCount++;
            } else {
                $errorCount++;
            }

            $items[] = [
                'number' => count($items) + 1,
                'text' => trim((string) $q),
                'options' => $opts,
                'answer' => $isValid ? $answerIndex : null,
                'valid' => $isValid,
                'errors' => $errors,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'items' => $items,
                'counts' => [
                    'total' => count($items),
                    'valid' => $validCount,
                    'error' => $errorCount,
                ],
                'backup' => $backupPath,
            ],
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $soal = Soal::with(['sesi.tugas', 'jawaban'])->findOrFail($id);
        return view('admin.soal.show', compact('soal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $soal = Soal::with(['sesi.tugas', 'jawaban'])->findOrFail($id);
        $sesi = $soal->sesi;

        // Load all soal with jawaban for preview
        $sesi->load(['soal.jawaban']);

        return view('admin.soal.edit', compact('soal', 'sesi'));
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
            'jawaban.*.is_correct' => 'nullable',
            'jawaban.*.pembahasan' => 'nullable|string',
            'jawaban.*.image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'question_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'kunci_essay' => 'nullable|string',
            'pembahasan' => 'nullable|string',
        ]);

        // BUG-001 FIX: Validate at least one correct answer for pilihan_ganda
        if ($validated['tipe'] === 'pilihan_ganda' && isset($validated['jawaban'])) {
            $hasCorrectAnswer = collect($validated['jawaban'])
                ->contains(fn($j) => isset($j['is_correct']) && $j['is_correct'] == '1');

            if (!$hasCorrectAnswer) {
                return back()
                    ->withInput()
                    ->withErrors(['jawaban' => 'Soal pilihan ganda harus memiliki minimal satu jawaban yang benar (centang kunci jawaban).']);
            }
        }

        $soal = Soal::findOrFail($id);

        // Handle question image upload
        if ($request->hasFile('question_image')) {
            // Delete old image if exists
            if ($soal->image_path && Storage::disk('public')->exists($soal->image_path)) {
                Storage::disk('public')->delete($soal->image_path);
            }
            $validated['image_path'] = $request->file('question_image')->store('questions', 'public');
        }

        // Update soal
        $soal->update([
            'tipe' => $validated['tipe'],
            'konten' => $validated['konten'],
            'poin' => $validated['poin'],
            'image_path' => $validated['image_path'] ?? $soal->image_path,
            'kunci_essay' => $validated['kunci_essay'] ?? null,
            'pembahasan' => $validated['pembahasan'] ?? null,
        ]);

        // DEBUG: Log what we received
        Log::info('Update Soal - Jawaban Data:', [
            'jawaban' => $validated['jawaban'] ?? 'NONE'
        ]);

        // Update jawaban for pilihan ganda
        if ($validated['tipe'] == 'pilihan_ganda' && isset($validated['jawaban'])) {
            // Delete existing jawaban
            $soal->jawaban()->delete();

            // Create new jawaban
            foreach ($validated['jawaban'] as $index => $jawabanData) {
                $data = [
                    'soal_id' => $soal->id,
                    'konten' => $jawabanData['konten'],
                    'is_correct' => isset($jawabanData['is_correct']) && $jawabanData['is_correct'] == '1' ? true : false,
                    'pembahasan' => $jawabanData['pembahasan'] ?? null,
                ];

                Log::info("Creating jawaban {$index}:", $data);

                // Handle answer image upload
                if ($request->hasFile("jawaban.{$index}.image")) {
                    $data['image_path'] = $request->file("jawaban.{$index}.image")->store('answers', 'public');
                }

                \App\Models\Jawaban::create($data);
            }
        }

        return redirect()->route('admin.soal.edit', $soal->id)
            ->with('success', 'Soal berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $soal = Soal::findOrFail($id);
        $sesiId = $soal->sesi_id;

        $soal->delete();

        // Update jumlah soal in sesi
        $sesi = Sesi::find($sesiId);
        $sesi->jumlah_soal = $sesi->soal()->count();
        $sesi->save();

        return redirect()->back()
            ->with('success', 'Soal berhasil dihapus!');
    }
}
