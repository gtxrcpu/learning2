<?php

namespace Tests\Feature\Tryout;

use App\Models\Soal;
use App\Models\Jawaban;
use App\Models\ActivityLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Test suite for Soal Input (Single Mode) functionality.
 * 
 * Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 1.7, 1.8, 1.9
 */
class SoalInputTest extends TryoutTestCase
{
    /**
     * Test creating a valid pilihan ganda soal.
     * 
     * Requirement 1.1: WHEN tester membuat soal pilihan ganda dengan data valid 
     * THEN THE System SHALL menyimpan soal ke database dengan semua field terisi benar
     */
    public function test_create_soal_pilihan_ganda_valid(): void
    {
        Storage::fake('public');

        $this->actingAsAdmin($this->admin);

        $response = $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Apa ibu kota Indonesia?',
            'poin' => 10,
            'urutan' => 1,
            'jawaban' => [
                ['konten' => 'Jakarta', 'is_correct' => true],
                ['konten' => 'Bandung', 'is_correct' => false],
                ['konten' => 'Surabaya', 'is_correct' => false],
                ['konten' => 'Medan', 'is_correct' => false],
            ],
        ]);

        $response->assertRedirect();

        // Assert soal is saved in database
        $this->assertDatabaseHas('soal', [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Apa ibu kota Indonesia?',
            'poin' => 10,
            'urutan' => 1,
        ]);

        // Assert all jawaban are saved
        $soal = Soal::where('konten', 'Apa ibu kota Indonesia?')->first();
        $this->assertNotNull($soal);
        $this->assertCount(4, $soal->jawaban);

        // Assert correct answer is marked
        $correctAnswer = $soal->jawaban->where('is_correct', true)->first();
        $this->assertNotNull($correctAnswer);
        $this->assertEquals('Jakarta', $correctAnswer->konten);
    }

    /**
     * Test creating a valid essay soal.
     * 
     * Requirement 1.2: WHEN tester membuat soal essay dengan data valid 
     * THEN THE System SHALL menyimpan soal ke database tanpa jawaban pilihan ganda
     */
    public function test_create_soal_essay_valid(): void
    {
        $this->actingAsAdmin($this->admin);

        $response = $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'essay',
            'konten' => 'Jelaskan proses fotosintesis pada tumbuhan.',
            'poin' => 20,
            'urutan' => 1,
            // Don't include jawaban for essay type
        ]);

        $response->assertRedirect();

        // Assert soal is saved in database
        $this->assertDatabaseHas('soal', [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'essay',
            'konten' => 'Jelaskan proses fotosintesis pada tumbuhan.',
            'poin' => 20,
        ]);

        // Assert no jawaban are created for essay
        $soal = Soal::where('konten', 'Jelaskan proses fotosintesis pada tumbuhan.')->first();
        $this->assertNotNull($soal);
        $this->assertCount(0, $soal->jawaban);
    }

    /**
     * Test validation for empty question.
     * 
     * Requirement 1.3: WHEN tester mencoba input soal dengan pertanyaan kosong 
     * THEN THE System SHALL menolak input dan menampilkan pesan error validasi
     */
    public function test_create_soal_with_empty_question(): void
    {
        $this->actingAsAdmin($this->admin);

        $response = $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => '', // Empty question
            'poin' => 10,
            'urutan' => 1,
            'jawaban' => [
                ['konten' => 'Option A', 'is_correct' => true],
                ['konten' => 'Option B', 'is_correct' => false],
            ],
        ]);

        $response->assertSessionHasErrors('konten');

        // Assert soal is NOT saved
        $this->assertDatabaseMissing('soal', [
            'sesi_id' => $this->sesi->id,
            'konten' => '',
        ]);
    }

    /**
     * Test validation for insufficient options (less than 2).
     * 
     * Requirement 1.4: WHEN tester mencoba input soal pilihan ganda dengan kurang dari 2 opsi jawaban 
     * THEN THE System SHALL menolak input dan menampilkan pesan error
     */
    public function test_create_soal_with_insufficient_options(): void
    {
        $this->actingAsAdmin($this->admin);

        $response = $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Test question?',
            'poin' => 10,
            'urutan' => 1,
            'jawaban' => [
                ['konten' => 'Only one option', 'is_correct' => true],
            ], // Only 1 option, should fail
        ]);

        $response->assertSessionHasErrors('jawaban');

        // Assert soal is NOT saved
        $this->assertDatabaseMissing('soal', [
            'konten' => 'Test question?',
        ]);
    }

    /**
     * Test validation for no correct answer marked.
     *
     * Requirement 1.5: WHEN tester mencoba input soal pilihan ganda tanpa menandai jawaban benar
     * THEN THE System SHALL menolak input dan menampilkan pesan error
     *
     * BUG-001 FIX: Server-side validation now enforces this requirement.
     */
    public function test_create_soal_without_correct_answer(): void
    {
        $this->actingAsAdmin($this->admin);

        // Attempt to create a soal without any correct answer
        $response = $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Question without correct answer?',
            'poin' => 10,
            'urutan' => 1,
            'jawaban' => [
                ['konten' => 'Option A'],  // no is_correct
                ['konten' => 'Option B'],  // no is_correct
                ['konten' => 'Option C'],  // no is_correct
            ],
        ]);

        // System MUST now reject this with a validation error (BUG-001 fixed)
        $response->assertSessionHasErrors('jawaban');

        // Soal must NOT have been saved to the database
        $soal = Soal::where('konten', 'Question without correct answer?')->first();
        $this->assertNull($soal, 'Soal without correct answer must NOT be saved to the database');
    }

    /**
     * Test uploading valid question image.
     * 
     * Requirement 1.6: WHEN tester upload gambar untuk soal dengan format valid (jpg, png) 
     * THEN THE System SHALL menyimpan gambar dan menyimpan path-nya di database
     */
    public function test_upload_question_image_valid(): void
    {
        Storage::fake('public');

        $this->actingAsAdmin($this->admin);

        $image = UploadedFile::fake()->image('question.jpg', 800, 600);

        $response = $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Question with image?',
            'poin' => 10,
            'urutan' => 1,
            'question_image' => $image,
            'jawaban' => [
                ['konten' => 'Option A', 'is_correct' => true],
                ['konten' => 'Option B', 'is_correct' => false],
            ],
        ]);

        $response->assertRedirect();

        // Assert soal is saved with image path
        $soal = Soal::where('konten', 'Question with image?')->first();
        $this->assertNotNull($soal);
        $this->assertNotNull($soal->image_path);

        // Assert image file exists in storage
        Storage::disk('public')->assertExists($soal->image_path);
    }

    /**
     * Test uploading invalid question image format.
     * 
     * Requirement 1.7: WHEN tester upload gambar dengan format invalid 
     * THEN THE System SHALL menolak upload dan menampilkan pesan error
     */
    public function test_upload_question_image_invalid(): void
    {
        Storage::fake('public');

        $this->actingAsAdmin($this->admin);

        // Create a fake PDF file (invalid format)
        $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Question with invalid image?',
            'poin' => 10,
            'urutan' => 1,
            'question_image' => $invalidFile,
            'jawaban' => [
                ['konten' => 'Option A', 'is_correct' => true],
                ['konten' => 'Option B', 'is_correct' => false],
            ],
        ]);

        $response->assertSessionHasErrors('question_image');

        // Assert soal is NOT saved
        $this->assertDatabaseMissing('soal', [
            'konten' => 'Question with invalid image?',
        ]);
    }

    /**
     * Test that jumlah_soal is updated in sesi after soal creation.
     * 
     * Requirement 1.8: WHEN soal berhasil disimpan 
     * THEN THE System SHALL mengupdate jumlah_soal di tabel sesi
     */
    public function test_soal_creation_updates_jumlah_soal(): void
    {
        $this->actingAsAdmin($this->admin);

        // Get initial jumlah_soal
        $initialCount = $this->sesi->jumlah_soal;

        // Create first soal
        $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'First question?',
            'poin' => 10,
            'urutan' => 1,
            'jawaban' => [
                ['konten' => 'Option A', 'is_correct' => true],
                ['konten' => 'Option B', 'is_correct' => false],
            ],
        ]);

        // Refresh sesi and check jumlah_soal increased
        $this->sesi->refresh();
        $this->assertEquals($initialCount + 1, $this->sesi->jumlah_soal);

        // Create second soal (essay type - no jawaban needed)
        $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'essay',
            'konten' => 'Second question?',
            'poin' => 20,
            'urutan' => 2,
        ]);

        // Refresh sesi and check jumlah_soal increased again
        $this->sesi->refresh();
        $this->assertEquals($initialCount + 2, $this->sesi->jumlah_soal);

        // Verify jumlah_soal matches actual count
        $this->assertJumlahSoalCorrect($this->sesi);
    }

    /**
     * Test that activity is logged when soal is created.
     * 
     * Requirement 1.9: WHEN soal berhasil disimpan 
     * THEN THE System SHALL mencatat aktivitas di activity_logs
     */
    public function test_soal_creation_logs_activity(): void
    {
        // First, register the observer for Soal model
        Soal::observe(\App\Observers\LogActivityObserver::class);

        $this->actingAsAdmin($this->admin);

        $response = $this->post(route('admin.soal.store'), [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Logged question?',
            'poin' => 10,
            'urutan' => 1,
            'jawaban' => [
                ['konten' => 'Option A', 'is_correct' => true],
                ['konten' => 'Option B', 'is_correct' => false],
            ],
        ]);

        $response->assertRedirect();

        // Get the created soal
        $soal = Soal::where('konten', 'Logged question?')->first();
        $this->assertNotNull($soal);

        // Assert activity log exists
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'model_type' => 'App\Models\Soal',
            'model_id' => $soal->id,
            'user_id' => $this->admin->id,
        ]);

        // Verify log contains IP address and user agent
        $log = ActivityLog::where('model_id', $soal->id)
            ->where('model_type', 'App\Models\Soal')
            ->first();

        $this->assertNotNull($log);
        $this->assertNotNull($log->ip_address);
        $this->assertNotNull($log->user_agent);
    }
}
