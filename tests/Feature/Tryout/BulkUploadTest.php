<?php

namespace Tests\Feature\Tryout;

use App\Models\Soal;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

/**
 * Test suite for Bulk Upload functionality.
 * 
 * Requirements: 2.1, 2.2, 2.3, 2.4, 2.5, 2.6, 2.7, 2.8, 2.9, 2.10, 2.11, 2.12
 */
class BulkUploadTest extends TryoutTestCase
{
    /**
     * Test bulk upload with valid Excel (.xlsx) format.
     * 
     * Requirement 2.1: WHEN tester upload file Excel (.xlsx) dengan format valid 
     * THEN THE System SHALL mem-parse semua soal dengan benar
     */
    public function test_bulk_upload_excel_valid(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create a valid Excel file content using PhpSpreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set headers
        $sheet->setCellValue('A1', 'PERTANYAAN');
        $sheet->setCellValue('B1', 'A');
        $sheet->setCellValue('C1', 'B');
        $sheet->setCellValue('D1', 'C');
        $sheet->setCellValue('E1', 'D');
        $sheet->setCellValue('F1', 'E');
        $sheet->setCellValue('G1', 'KUNCI');
        
        // Add test questions
        $sheet->setCellValue('A2', 'Apa ibu kota Indonesia?');
        $sheet->setCellValue('B2', 'Jakarta');
        $sheet->setCellValue('C2', 'Bandung');
        $sheet->setCellValue('D2', 'Surabaya');
        $sheet->setCellValue('E2', 'Medan');
        $sheet->setCellValue('F2', '');
        $sheet->setCellValue('G2', 'A');
        
        $sheet->setCellValue('A3', 'Siapa presiden pertama Indonesia?');
        $sheet->setCellValue('B3', 'Soekarno');
        $sheet->setCellValue('C3', 'Soeharto');
        $sheet->setCellValue('D3', 'Habibie');
        $sheet->setCellValue('E3', 'Megawati');
        $sheet->setCellValue('F3', '');
        $sheet->setCellValue('G3', 'A');
        
        // Write to temporary file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'test_excel_');
        $writer->save($tempFile);
        
        // Create UploadedFile from temp file
        $file = new UploadedFile($tempFile, 'test_questions.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

        // Test validation endpoint
        $response = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        
        $data = $response->json('data');
        $this->assertEquals(2, $data['counts']['total']);
        $this->assertEquals(2, $data['counts']['valid']);
        $this->assertEquals(0, $data['counts']['error']);
        
        // Verify parsed questions
        $this->assertCount(2, $data['items']);
        $this->assertEquals('Apa ibu kota Indonesia?', $data['items'][0]['text']);
        $this->assertEquals(['Jakarta', 'Bandung', 'Surabaya', 'Medan'], $data['items'][0]['options']);
        $this->assertEquals(0, $data['items'][0]['answer']); // A = index 0
        $this->assertTrue($data['items'][0]['valid']);
        
        // Cleanup
        unlink($tempFile);
    }

    /**
     * Test bulk upload with CSV file using pipe delimiter.
     * 
     * Requirement 2.2: WHEN tester upload file CSV dengan delimiter pipe (|) 
     * THEN THE System SHALL mem-parse semua soal dengan benar
     */
    public function test_bulk_upload_csv_with_pipe_delimiter(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create CSV content with pipe delimiter
        $csvContent = "PERTANYAAN|A|B|C|D|E|KUNCI\n";
        $csvContent .= "Apa ibu kota Indonesia?|Jakarta|Bandung|Surabaya|Medan||A\n";
        $csvContent .= "Siapa presiden pertama Indonesia?|Soekarno|Soeharto|Habibie|Megawati||A\n";
        
        $file = UploadedFile::fake()->createWithContent('test_questions.csv', $csvContent);

        // Test validation endpoint
        $response = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        
        $data = $response->json('data');
        $this->assertEquals(2, $data['counts']['total']);
        $this->assertEquals(2, $data['counts']['valid']);
        $this->assertEquals(0, $data['counts']['error']);
        
        // Verify pipe delimiter was detected and used
        $this->assertCount(2, $data['items']);
        $this->assertEquals('Apa ibu kota Indonesia?', $data['items'][0]['text']);
    }

    /**
     * Test bulk upload with Word (.docx) format.
     * 
     * Requirement 2.3: WHEN tester upload file Word (.docx) dengan format valid 
     * THEN THE System SHALL mem-parse semua soal dengan benar
     */
    public function test_bulk_upload_word_valid(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create a Word document with PhpWord
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $section = $phpWord->addSection();
        
        // Add header
        $section->addText('PERTANYAAN|A|B|C|D|E|KUNCI');
        
        // Add questions
        $section->addText('Apa ibu kota Indonesia?|Jakarta|Bandung|Surabaya|Medan||A');
        $section->addText('Siapa presiden pertama Indonesia?|Soekarno|Soeharto|Habibie|Megawati||A');
        
        // Write to temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'test_word_');
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);
        
        // Create UploadedFile from temp file
        $file = new UploadedFile($tempFile, 'test_questions.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', null, true);

        // Test validation endpoint
        $response = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        
        $data = $response->json('data');
        $this->assertEquals(2, $data['counts']['total']);
        $this->assertEquals(2, $data['counts']['valid']);
        
        // Cleanup
        unlink($tempFile);
    }

    /**
     * Test rejection for invalid header format.
     * 
     * Requirement 2.4: WHEN tester upload file dengan format header tidak sesuai 
     * THEN THE System SHALL menolak file dan menampilkan pesan error spesifik
     */
    public function test_bulk_upload_invalid_header(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create CSV with invalid headers
        $csvContent = "QUESTION|OPTION1|OPTION2|ANSWER\n"; // Wrong header names
        $csvContent .= "Test question?|Option A|Option B|A\n";
        
        $file = UploadedFile::fake()->createWithContent('invalid_headers.csv', $csvContent);

        // Test validation endpoint
        $response = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
        
        $this->assertStringContainsString('Header file tidak valid', $response->json('message'));
    }

    /**
     * Test detection of duplicate questions with database.
     * 
     * Requirement 2.5: WHEN file berisi soal duplikat dengan database 
     * THEN THE System SHALL menandai soal tersebut sebagai invalid dalam preview
     */
    public function test_bulk_upload_detects_duplicate_in_database(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create an existing soal in database
        $existingSoal = Soal::factory()->create([
            'sesi_id' => $this->sesi->id,
            'konten' => 'Apa ibu kota Indonesia?',
            'tipe' => 'pilihan_ganda',
        ]);

        // Create CSV with duplicate question
        $csvContent = "PERTANYAAN|A|B|C|D|E|KUNCI\n";
        $csvContent .= "Apa ibu kota Indonesia?|Jakarta|Bandung|Surabaya|Medan||A\n"; // Duplicate
        $csvContent .= "Siapa presiden pertama Indonesia?|Soekarno|Soeharto|Habibie|Megawati||A\n"; // New
        
        $file = UploadedFile::fake()->createWithContent('test_duplicate.csv', $csvContent);

        // Test validation endpoint
        $response = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertEquals(2, $data['counts']['total']);
        $this->assertEquals(1, $data['counts']['valid']); // Only 1 valid (non-duplicate)
        $this->assertEquals(1, $data['counts']['error']); // 1 duplicate
        
        // Verify first item is marked as invalid due to duplicate
        $this->assertFalse($data['items'][0]['valid']);
        $this->assertContains('Duplikasi dengan soal yang sudah ada di database', $data['items'][0]['errors']);
        
        // Verify second item is valid
        $this->assertTrue($data['items'][1]['valid']);
    }

    /**
     * Test detection of duplicate questions within file.
     * 
     * Requirement 2.6: WHEN file berisi soal duplikat dalam file yang sama 
     * THEN THE System SHALL menandai soal tersebut sebagai invalid dalam preview
     */
    public function test_bulk_upload_detects_duplicate_in_file(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create CSV with duplicate questions in same file
        $csvContent = "PERTANYAAN|A|B|C|D|E|KUNCI\n";
        $csvContent .= "Apa ibu kota Indonesia?|Jakarta|Bandung|Surabaya|Medan||A\n";
        $csvContent .= "Apa ibu kota Indonesia?|Jakarta|Bandung|Surabaya|Medan||A\n"; // Duplicate
        
        $file = UploadedFile::fake()->createWithContent('test_duplicate_in_file.csv', $csvContent);

        // Test validation endpoint
        $response = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertEquals(2, $data['counts']['total']);
        $this->assertEquals(1, $data['counts']['valid']); // Only first occurrence is valid
        $this->assertEquals(1, $data['counts']['error']); // Second is duplicate
        
        // Verify second item is marked as invalid due to duplicate
        $this->assertFalse($data['items'][1]['valid']);
        $this->assertContains('Duplikasi dalam file upload', $data['items'][1]['errors']);
    }

    /**
     * Test validation for invalid answer key.
     * 
     * Requirement 2.7: WHEN file berisi soal dengan kunci jawaban tidak valid (bukan A-E) 
     * THEN THE System SHALL menandai soal tersebut sebagai invalid
     */
    public function test_bulk_upload_invalid_answer_key(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create CSV with invalid answer key
        $csvContent = "PERTANYAAN|A|B|C|D|E|KUNCI\n";
        $csvContent .= "Test question?|Option A|Option B|Option C|Option D||X\n"; // Invalid key 'X'
        
        $file = UploadedFile::fake()->createWithContent('invalid_key.csv', $csvContent);

        // Test validation endpoint
        $response = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertEquals(1, $data['counts']['total']);
        $this->assertEquals(0, $data['counts']['valid']);
        $this->assertEquals(1, $data['counts']['error']);
        
        // Verify error message
        $this->assertFalse($data['items'][0]['valid']);
        $this->assertContains('Kunci jawaban harus A, B, C, D, atau E', $data['items'][0]['errors']);
    }

    /**
     * Test validation for empty options.
     * 
     * Requirement 2.8: WHEN file berisi soal dengan opsi jawaban kosong 
     * THEN THE System SHALL menandai soal tersebut sebagai invalid
     */
    public function test_bulk_upload_empty_options(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create CSV with empty options
        $csvContent = "PERTANYAAN|A|B|C|D|E|KUNCI\n";
        $csvContent .= "Test question?||Option B|||A\n"; // Empty option A
        
        $file = UploadedFile::fake()->createWithContent('empty_options.csv', $csvContent);

        // Test validation endpoint
        $response = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertEquals(1, $data['counts']['total']);
        $this->assertEquals(0, $data['counts']['valid']);
        $this->assertEquals(1, $data['counts']['error']);
        
        // Verify error message
        $this->assertFalse($data['items'][0]['valid']);
        $this->assertContains('Ada opsi jawaban yang kosong', $data['items'][0]['errors']);
    }

    /**
     * Test that only valid questions are saved.
     * 
     * Requirement 2.9: WHEN tester konfirmasi upload setelah preview 
     * THEN THE System SHALL menyimpan hanya soal yang valid ke database
     */
    public function test_bulk_upload_saves_only_valid_questions(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create mixed valid/invalid questions
        $questions = [
            [
                'number' => 1,
                'text' => 'Valid question 1?',
                'options' => ['A', 'B', 'C', 'D'],
                'answer' => 0,
                'valid' => true,
                'errors' => [],
            ],
            [
                'number' => 2,
                'text' => 'Invalid question',
                'options' => ['A'],
                'answer' => null,
                'valid' => false,
                'errors' => ['Minimal 2 opsi jawaban diperlukan'],
            ],
            [
                'number' => 3,
                'text' => 'Valid question 2?',
                'options' => ['A', 'B', 'C'],
                'answer' => 1,
                'valid' => true,
                'errors' => [],
            ],
        ];

        $initialCount = $this->sesi->soal()->count();

        // Test bulk store endpoint
        $response = $this->post(route('admin.soal.bulk-store'), [
            'sesi_id' => $this->sesi->id,
            'parsed_questions' => json_encode($questions),
        ]);

        $response->assertRedirect();
        
        // Verify only valid questions were saved
        $this->sesi->refresh();
        $this->assertEquals($initialCount + 2, $this->sesi->soal()->count()); // Only 2 valid questions
        
        // Verify jumlah_soal was updated
        $this->assertEquals($initialCount + 2, $this->sesi->jumlah_soal);
        
        // Verify the valid questions exist
        $this->assertDatabaseHas('soal', [
            'sesi_id' => $this->sesi->id,
            'konten' => 'Valid question 1?',
        ]);
        
        $this->assertDatabaseHas('soal', [
            'sesi_id' => $this->sesi->id,
            'konten' => 'Valid question 2?',
        ]);
        
        // Verify invalid question was NOT saved
        $this->assertDatabaseMissing('soal', [
            'sesi_id' => $this->sesi->id,
            'konten' => 'Invalid question',
        ]);
    }

    /**
     * Test backup file creation.
     * 
     * Requirement 2.10: WHEN bulk upload berhasil 
     * THEN THE System SHALL menyimpan backup file di storage dengan retention 30 hari
     */
    public function test_bulk_upload_creates_backup_file(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create CSV file
        $csvContent = "PERTANYAAN|A|B|C|D|E|KUNCI\n";
        $csvContent .= "Test question?|Option A|Option B|Option C|Option D||A\n";
        
        $file = UploadedFile::fake()->createWithContent('test_backup.csv', $csvContent);

        // Test validation endpoint (which creates backup)
        $response = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $backupPath = $data['backup'];
        
        // Verify backup path is returned
        $this->assertNotNull($backupPath);
        $this->assertStringContainsString('bulk_soal/' . $this->sesi->id, $backupPath);
        
        // Verify backup file exists in storage
        Storage::disk('local')->assertExists($backupPath);
    }

    /**
     * Test logging of success/failure counts.
     * 
     * Requirement 2.11: WHEN bulk upload berhasil 
     * THEN THE System SHALL mencatat jumlah soal berhasil dan gagal
     */
    public function test_bulk_upload_logs_success_failure_counts(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        // Clear logs before test
        Log::shouldReceive('info')
            ->once()
            ->withArgs(function ($message, $context) {
                return $message === '[BulkUpload] Backup stored' &&
                       isset($context['sesi_id']) &&
                       isset($context['path']);
            });
        
        Log::shouldReceive('info')
            ->once()
            ->withArgs(function ($message, $context) {
                return $message === '[BulkUpload] Stored from backup' &&
                       isset($context['count']) &&
                       $context['count'] === 2;
            });
        
        $this->actingAsAdmin($this->admin);

        // Create CSV file
        $csvContent = "PERTANYAAN|A|B|C|D|E|KUNCI\n";
        $csvContent .= "Question 1?|A|B|C|D||A\n";
        $csvContent .= "Question 2?|A|B|C|D||B\n";
        
        $file = UploadedFile::fake()->createWithContent('test_logging.csv', $csvContent);

        // Validate
        $validateResponse = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);

        $data = $validateResponse->json('data');
        
        // Store
        $this->post(route('admin.soal.bulk-store'), [
            'sesi_id' => $this->sesi->id,
            'parsed_questions' => json_encode($data['items']),
            'backup_path' => $data['backup'],
        ]);
    }

    /**
     * Test bulk upload performance with 100 questions.
     * 
     * Requirement 2.12: WHEN bulk upload dengan 100 soal valid 
     * THEN THE System SHALL menyelesaikan proses dalam waktu kurang dari 10 detik
     */
    public function test_bulk_upload_100_questions_performance(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        
        $this->actingAsAdmin($this->admin);

        // Create CSV with 100 questions
        $csvContent = "PERTANYAAN|A|B|C|D|E|KUNCI\n";
        for ($i = 1; $i <= 100; $i++) {
            $csvContent .= "Question number {$i}?|Option A|Option B|Option C|Option D||A\n";
        }
        
        $file = UploadedFile::fake()->createWithContent('100_questions.csv', $csvContent);

        // Measure validation time
        $startTime = microtime(true);
        
        $validateResponse = $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $file,
        ]);
        
        $validateResponse->assertStatus(200);
        $data = $validateResponse->json('data');
        
        // Verify all 100 questions are valid
        $this->assertEquals(100, $data['counts']['total']);
        $this->assertEquals(100, $data['counts']['valid']);
        
        // Measure store time
        $storeResponse = $this->post(route('admin.soal.bulk-store'), [
            'sesi_id' => $this->sesi->id,
            'parsed_questions' => json_encode($data['items']),
            'backup_path' => $data['backup'],
        ]);
        
        $totalTime = microtime(true) - $startTime;
        
        $storeResponse->assertRedirect();
        
        // Assert total time is under 10 seconds
        $this->assertLessThan(10.0, $totalTime, 
            "Bulk upload of 100 questions took {$totalTime}s, should be under 10s");
        
        // Verify all questions were saved
        $this->sesi->refresh();
        $this->assertEquals(100, $this->sesi->soal()->count());
        $this->assertEquals(100, $this->sesi->jumlah_soal);
        
        // Log performance metric
        Log::info('[Performance Test] Bulk upload 100 questions', [
            'time' => $totalTime,
            'threshold' => 10.0,
            'passed' => $totalTime < 10.0,
        ]);
    }
}
