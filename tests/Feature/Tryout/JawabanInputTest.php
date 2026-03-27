<?php

namespace Tests\Feature\Tryout;

use App\Models\Soal;
use App\Models\Jawaban;
use App\Models\Pengumpulan;
use App\Models\TryoutSiswa;
use Carbon\Carbon;

/**
 * Test suite for Jawaban Input (Answer Submission) functionality.
 * 
 * Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 3.6, 3.7, 3.8
 */
class JawabanInputTest extends TryoutTestCase
{
    protected TryoutSiswa $tryoutSession;
    protected Soal $soalSingleChoice;
    protected Soal $soalMultipleChoice;
    protected Soal $soalEssay;

    /**
     * Setup test data for jawaban input tests.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Create soal with different types
        $this->soalSingleChoice = $this->createSoalWithJawaban([
            'tipe' => 'pilihan_ganda',
            'konten' => 'Single choice question?',
            'urutan' => 1,
        ], 4);

        // Create multiple choice soal (2 correct answers)
        $this->soalMultipleChoice = Soal::factory()->create([
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Multiple choice question?',
            'urutan' => 2,
        ]);
        
        // Create 4 jawaban with 2 correct
        for ($i = 0; $i < 4; $i++) {
            Jawaban::factory()->create([
                'soal_id' => $this->soalMultipleChoice->id,
                'konten' => "Option " . chr(65 + $i),
                'is_correct' => $i < 2, // First 2 are correct
            ]);
        }
        $this->sesi->increment('jumlah_soal');

        // Create essay soal
        $this->soalEssay = Soal::factory()->create([
            'sesi_id' => $this->sesi->id,
            'tipe' => 'essay',
            'konten' => 'Essay question?',
            'urutan' => 3,
        ]);
        $this->sesi->increment('jumlah_soal');

        // Create tryout session for student
        $this->tryoutSession = $this->createTryoutSession($this->student, $this->tugas);
    }

    /**
     * Test answering single choice question.
     * 
     * Requirement 3.1: WHEN siswa menjawab soal pilihan ganda single answer 
     * THEN THE System SHALL menyimpan jawaban_id di tabel pengumpulan
     */
    public function test_answer_single_choice_question(): void
    {
        $this->actingAsStudent($this->student);

        $jawaban = $this->soalSingleChoice->jawaban->first();

        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $jawaban->id,
            'sisa_waktu' => 1800,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true, 'type' => 'single']);

        // Assert pengumpulan is saved with jawaban_id
        $this->assertDatabaseHas('pengumpulan', [
            'tryout_siswa_id' => $this->tryoutSession->id,
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $jawaban->id,
            'user_id' => $this->student->id,
            'tugas_id' => $this->tugas->id,
        ]);

        // Verify jawaban_essay is null for pilihan ganda
        $pengumpulan = Pengumpulan::where('tryout_siswa_id', $this->tryoutSession->id)
            ->where('soal_id', $this->soalSingleChoice->id)
            ->first();
        
        $this->assertNotNull($pengumpulan);
        $this->assertNull($pengumpulan->jawaban_essay);
    }

    /**
     * Test answering multiple choice question.
     * 
     * Requirement 3.2: WHEN siswa menjawab soal pilihan ganda multiple answer 
     * THEN THE System SHALL menyimpan semua jawaban_id yang dipilih
     */
    public function test_answer_multiple_choice_question(): void
    {
        $this->actingAsStudent($this->student);

        $jawabanIds = $this->soalMultipleChoice->jawaban->take(2)->pluck('id')->toArray();

        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalMultipleChoice->id,
            'jawaban_ids' => $jawabanIds,
            'sisa_waktu' => 1800,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true, 'type' => 'multiple']);

        // Assert all selected jawaban are saved
        foreach ($jawabanIds as $jawabanId) {
            $this->assertDatabaseHas('pengumpulan', [
                'tryout_siswa_id' => $this->tryoutSession->id,
                'soal_id' => $this->soalMultipleChoice->id,
                'jawaban_id' => $jawabanId,
            ]);
        }

        // Verify count matches
        $count = Pengumpulan::where('tryout_siswa_id', $this->tryoutSession->id)
            ->where('soal_id', $this->soalMultipleChoice->id)
            ->count();
        
        $this->assertEquals(count($jawabanIds), $count);
    }

    /**
     * Test updating existing answer.
     * 
     * Requirement 3.3: WHEN siswa mengubah jawaban yang sudah ada 
     * THEN THE System SHALL mengupdate record pengumpulan yang ada
     */
    public function test_update_existing_answer(): void
    {
        $this->actingAsStudent($this->student);

        $firstJawaban = $this->soalSingleChoice->jawaban->first();
        $secondJawaban = $this->soalSingleChoice->jawaban->skip(1)->first();

        // Submit first answer
        $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $firstJawaban->id,
            'sisa_waktu' => 1800,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        // Verify first answer is saved
        $this->assertDatabaseHas('pengumpulan', [
            'tryout_siswa_id' => $this->tryoutSession->id,
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $firstJawaban->id,
        ]);

        // Update to second answer
        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $secondJawaban->id,
            'sisa_waktu' => 1700,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        $response->assertStatus(200);

        // Verify answer is updated (not duplicated)
        $this->assertDatabaseHas('pengumpulan', [
            'tryout_siswa_id' => $this->tryoutSession->id,
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $secondJawaban->id,
        ]);

        // Verify first answer is no longer in database
        $this->assertDatabaseMissing('pengumpulan', [
            'tryout_siswa_id' => $this->tryoutSession->id,
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $firstJawaban->id,
        ]);

        // Verify only one pengumpulan record exists for this soal
        $count = Pengumpulan::where('tryout_siswa_id', $this->tryoutSession->id)
            ->where('soal_id', $this->soalSingleChoice->id)
            ->count();
        
        $this->assertEquals(1, $count, 'Should have exactly one pengumpulan record after update');
    }

    /**
     * Test answering essay question.
     * 
     * Requirement 3.4: WHEN siswa menjawab soal essay 
     * THEN THE System SHALL menyimpan teks jawaban di field jawaban_essay
     */
    public function test_answer_essay_question(): void
    {
        $this->actingAsStudent($this->student);

        $essayAnswer = 'This is my detailed essay answer explaining the concept thoroughly.';

        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalEssay->id,
            'jawaban_essay' => $essayAnswer,
            'sisa_waktu' => 1800,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert pengumpulan is saved with jawaban_essay
        $this->assertDatabaseHas('pengumpulan', [
            'tryout_siswa_id' => $this->tryoutSession->id,
            'soal_id' => $this->soalEssay->id,
            'jawaban_essay' => $essayAnswer,
        ]);

        // Verify jawaban_id is null for essay
        $pengumpulan = Pengumpulan::where('tryout_siswa_id', $this->tryoutSession->id)
            ->where('soal_id', $this->soalEssay->id)
            ->first();
        
        $this->assertNotNull($pengumpulan);
        $this->assertNull($pengumpulan->jawaban_id);
    }

    /**
     * Test rejection for invalid session token.
     * 
     * Requirement 3.5: WHEN siswa mengirim jawaban dengan session_token tidak valid 
     * THEN THE System SHALL menolak request dengan status 403
     */
    public function test_answer_with_invalid_session_token(): void
    {
        $this->actingAsStudent($this->student);

        $jawaban = $this->soalSingleChoice->jawaban->first();

        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $jawaban->id,
            'sisa_waktu' => 1800,
            'session_token' => 'invalid_token_12345',
        ]);

        $response->assertStatus(403);
        $response->assertJson(['success' => false]);

        // Assert no pengumpulan is saved
        $this->assertDatabaseMissing('pengumpulan', [
            'tryout_siswa_id' => $this->tryoutSession->id,
            'soal_id' => $this->soalSingleChoice->id,
        ]);
    }

    /**
     * Test that sisa_waktu is updated when answer is submitted.
     * 
     * Requirement 3.6: WHEN siswa mengirim jawaban 
     * THEN THE System SHALL mengupdate sisa_waktu di tryout_siswa
     */
    public function test_answer_updates_sisa_waktu(): void
    {
        $this->actingAsStudent($this->student);

        $initialSisaWaktu = $this->tryoutSession->sisa_waktu;
        $newSisaWaktu = 1500; // 25 minutes remaining

        $jawaban = $this->soalSingleChoice->jawaban->first();

        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $jawaban->id,
            'sisa_waktu' => $newSisaWaktu,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        $response->assertStatus(200);

        // Refresh tryout session and verify sisa_waktu is updated
        $this->tryoutSession->refresh();
        $this->assertEquals($newSisaWaktu, $this->tryoutSession->sisa_waktu);
        $this->assertNotEquals($initialSisaWaktu, $this->tryoutSession->sisa_waktu);
    }

    /**
     * Test that last_activity timestamp is updated when answer is submitted.
     * 
     * Requirement 3.7: WHEN siswa mengirim jawaban 
     * THEN THE System SHALL mengupdate last_activity timestamp
     */
    public function test_answer_updates_last_activity(): void
    {
        $this->actingAsStudent($this->student);

        // Set last_activity to past time
        $pastTime = Carbon::now()->subMinutes(10);
        $this->tryoutSession->update(['last_activity' => $pastTime]);

        $jawaban = $this->soalSingleChoice->jawaban->first();

        // Submit answer
        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $jawaban->id,
            'sisa_waktu' => 1800,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        $response->assertStatus(200);

        // Refresh and verify last_activity is updated
        $this->tryoutSession->refresh();
        
        $this->assertNotNull($this->tryoutSession->last_activity);
        $this->assertTrue(
            $this->tryoutSession->last_activity->greaterThan($pastTime),
            'last_activity should be updated to current time'
        );
        
        // Verify it's within last few seconds
        $this->assertTrue(
            $this->tryoutSession->last_activity->diffInSeconds(Carbon::now()) < 5,
            'last_activity should be very recent'
        );
    }

    /**
     * Test that state is updated with last_answer_at and last_question.
     * 
     * Requirement 3.8: WHEN siswa mengirim jawaban 
     * THEN THE System SHALL mengupdate state dengan last_answer_at dan last_question
     */
    public function test_answer_updates_state(): void
    {
        $this->actingAsStudent($this->student);

        $jawaban = $this->soalSingleChoice->jawaban->first();

        // Submit answer
        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalSingleChoice->id,
            'jawaban_id' => $jawaban->id,
            'sisa_waktu' => 1800,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        $response->assertStatus(200);

        // Refresh and verify state is updated
        $this->tryoutSession->refresh();
        
        $state = $this->tryoutSession->state;
        $this->assertIsArray($state);
        
        // Verify last_answer_at is set
        $this->assertArrayHasKey('last_answer_at', $state);
        $this->assertNotNull($state['last_answer_at']);
        
        // Verify last_question is set to the soal_id
        $this->assertArrayHasKey('last_question', $state);
        $this->assertEquals($this->soalSingleChoice->id, $state['last_question']);
        
        // Verify last_answer_at is a valid ISO timestamp
        $lastAnswerAt = Carbon::parse($state['last_answer_at']);
        $this->assertInstanceOf(Carbon::class, $lastAnswerAt);
        $this->assertTrue(
            $lastAnswerAt->diffInSeconds(Carbon::now()) < 5,
            'last_answer_at should be very recent'
        );
    }

    /**
     * Test updating multiple choice answer (delete old, insert new).
     * 
     * Additional test: Verify that updating multiple choice answers
     * properly deletes old selections and inserts new ones.
     */
    public function test_update_multiple_choice_answer(): void
    {
        $this->actingAsStudent($this->student);

        $allJawaban = $this->soalMultipleChoice->jawaban;
        $firstSelection = $allJawaban->take(2)->pluck('id')->toArray();
        $secondSelection = $allJawaban->skip(2)->take(2)->pluck('id')->toArray();

        // Submit first selection
        $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalMultipleChoice->id,
            'jawaban_ids' => $firstSelection,
            'sisa_waktu' => 1800,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        // Verify first selection is saved
        foreach ($firstSelection as $jawabanId) {
            $this->assertDatabaseHas('pengumpulan', [
                'tryout_siswa_id' => $this->tryoutSession->id,
                'soal_id' => $this->soalMultipleChoice->id,
                'jawaban_id' => $jawabanId,
            ]);
        }

        // Update to second selection
        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'soal_id' => $this->soalMultipleChoice->id,
            'jawaban_ids' => $secondSelection,
            'sisa_waktu' => 1700,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        $response->assertStatus(200);

        // Verify second selection is saved
        foreach ($secondSelection as $jawabanId) {
            $this->assertDatabaseHas('pengumpulan', [
                'tryout_siswa_id' => $this->tryoutSession->id,
                'soal_id' => $this->soalMultipleChoice->id,
                'jawaban_id' => $jawabanId,
            ]);
        }

        // Verify first selection is deleted
        foreach ($firstSelection as $jawabanId) {
            $this->assertDatabaseMissing('pengumpulan', [
                'tryout_siswa_id' => $this->tryoutSession->id,
                'soal_id' => $this->soalMultipleChoice->id,
                'jawaban_id' => $jawabanId,
            ]);
        }

        // Verify count matches new selection
        $count = Pengumpulan::where('tryout_siswa_id', $this->tryoutSession->id)
            ->where('soal_id', $this->soalMultipleChoice->id)
            ->count();
        
        $this->assertEquals(count($secondSelection), $count);
    }

    /**
     * Test time-only update (no answer submission).
     * 
     * Additional test: Verify that submitting only time update
     * (without soal_id) updates sisa_waktu and last_activity.
     */
    public function test_time_only_update(): void
    {
        $this->actingAsStudent($this->student);

        $initialSisaWaktu = $this->tryoutSession->sisa_waktu;
        $newSisaWaktu = 1600;

        // Submit time update without soal_id
        $response = $this->postJson(route('tryout.answer', $this->tryoutSession->id), [
            'sisa_waktu' => $newSisaWaktu,
            'session_token' => $this->tryoutSession->session_token,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verify sisa_waktu is updated
        $this->tryoutSession->refresh();
        $this->assertEquals($newSisaWaktu, $this->tryoutSession->sisa_waktu);

        // Verify last_activity is updated
        $this->assertNotNull($this->tryoutSession->last_activity);
        $this->assertTrue(
            $this->tryoutSession->last_activity->diffInSeconds(Carbon::now()) < 5
        );

        // Verify state has last_ping_at
        $state = $this->tryoutSession->state;
        $this->assertArrayHasKey('last_ping_at', $state);
    }
}
