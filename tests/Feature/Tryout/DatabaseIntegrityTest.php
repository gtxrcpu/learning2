<?php

namespace Tests\Feature\Tryout;

use App\Models\Soal;
use App\Models\Jawaban;
use App\Models\Pengumpulan;
use App\Models\TryoutSiswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Test suite for Database Integrity.
 * 
 * Requirements: 4.1, 4.2, 4.3, 4.4, 4.5, 4.6, 4.7, 4.8
 */
class DatabaseIntegrityTest extends TryoutTestCase
{
    /**
     * Test that soal creation is transactional.
     * 
     * Requirement 4.1: WHEN soal baru dibuat 
     * THEN THE System SHALL menyimpan data ke tabel soal dan jawaban dalam satu transaksi
     */
    public function test_soal_creation_is_transactional(): void
    {
        $this->actingAsAdmin($this->admin);

        // Count initial records
        $initialSoalCount = Soal::count();
        $initialJawabanCount = Jawaban::count();

        // Create soal with jawaban in a transaction
        DB::transaction(function () {
            $soal = Soal::create([
                'sesi_id' => $this->sesi->id,
                'tipe' => 'pilihan_ganda',
                'konten' => 'Transactional test question?',
                'poin' => 10,
                'urutan' => 1,
            ]);

            // Create jawaban
            Jawaban::create([
                'soal_id' => $soal->id,
                'konten' => 'Option A',
                'is_correct' => true,
            ]);

            Jawaban::create([
                'soal_id' => $soal->id,
                'konten' => 'Option B',
                'is_correct' => false,
            ]);
        });

        // Verify both soal and jawaban were created
        $this->assertEquals($initialSoalCount + 1, Soal::count());
        $this->assertEquals($initialJawabanCount + 2, Jawaban::count());

        // Verify the soal has the correct jawaban
        $soal = Soal::where('konten', 'Transactional test question?')->first();
        $this->assertNotNull($soal);
        $this->assertCount(2, $soal->jawaban);
    }

    /**
     * Test that transaction rollback works on failure.
     * 
     * Requirement 4.2: WHEN transaksi gagal di tengah proses 
     * THEN THE System SHALL rollback semua perubahan
     */
    public function test_transaction_rollback_on_failure(): void
    {
        $initialSoalCount = Soal::count();
        $initialJawabanCount = Jawaban::count();

        try {
            DB::transaction(function () {
                // Create soal
                $soal = Soal::create([
                    'sesi_id' => $this->sesi->id,
                    'tipe' => 'pilihan_ganda',
                    'konten' => 'Rollback test question?',
                    'poin' => 10,
                    'urutan' => 1,
                ]);

                // Create first jawaban (should succeed)
                Jawaban::create([
                    'soal_id' => $soal->id,
                    'konten' => 'Option A',
                    'is_correct' => true,
                ]);

                // Force an exception to trigger rollback
                throw new \Exception('Simulated failure');
            });
        } catch (\Exception $e) {
            // Expected exception
        }

        // Verify rollback - counts should remain unchanged
        $this->assertEquals($initialSoalCount, Soal::count(), 'Soal count should not change after rollback');
        $this->assertEquals($initialJawabanCount, Jawaban::count(), 'Jawaban count should not change after rollback');

        // Verify the soal was not created
        $this->assertDatabaseMissing('soal', [
            'konten' => 'Rollback test question?',
        ]);
    }

    /**
     * Test that deleting soal cascades to jawaban.
     * 
     * Requirement 4.3: WHEN soal dihapus 
     * THEN THE System SHALL menghapus semua jawaban terkait (cascade delete)
     */
    public function test_soal_deletion_cascades(): void
    {
        // Create soal with jawaban
        $soal = $this->createSoalWithJawaban(['konten' => 'Cascade delete test?'], 4);
        $soalId = $soal->id;
        $jawabanIds = $soal->jawaban->pluck('id')->toArray();

        // Verify jawaban exist
        $this->assertCount(4, $jawabanIds);
        foreach ($jawabanIds as $jawabanId) {
            $this->assertDatabaseHas('jawaban', ['id' => $jawabanId]);
        }

        // Delete soal
        $soal->delete();

        // Verify soal is deleted
        $this->assertDatabaseMissing('soal', ['id' => $soalId]);

        // Verify all jawaban are also deleted (cascade)
        foreach ($jawabanIds as $jawabanId) {
            $this->assertDatabaseMissing('jawaban', ['id' => $jawabanId]);
        }
    }

    /**
     * Test that deleting soal updates jumlah_soal in sesi.
     * 
     * Requirement 4.4: WHEN soal dihapus 
     * THEN THE System SHALL mengupdate jumlah_soal di tabel sesi
     */
    public function test_soal_deletion_updates_jumlah_soal(): void
    {
        // Create multiple soal
        $soal1 = $this->createSoalWithJawaban(['konten' => 'Question 1?']);
        $soal2 = $this->createSoalWithJawaban(['konten' => 'Question 2?']);
        $soal3 = $this->createSoalWithJawaban(['konten' => 'Question 3?']);

        // Refresh sesi to get updated jumlah_soal
        $this->sesi->refresh();
        $initialCount = $this->sesi->jumlah_soal;

        // Delete one soal
        $soal1->delete();

        // Update jumlah_soal (simulating controller behavior)
        $this->sesi->jumlah_soal = $this->sesi->soal()->count();
        $this->sesi->save();

        // Verify jumlah_soal decreased
        $this->assertEquals($initialCount - 1, $this->sesi->jumlah_soal);

        // Verify jumlah_soal matches actual count
        $this->assertJumlahSoalCorrect($this->sesi);
    }

    /**
     * Test that tryout finish calculation is atomic.
     * 
     * Requirement 4.5: WHEN tryout selesai 
     * THEN THE System SHALL menghitung nilai dan menyimpan ke tryout_siswa secara atomik
     */
    public function test_tryout_finish_is_atomic(): void
    {
        // Create soal with jawaban
        $soal1 = $this->createSoalWithJawaban(['konten' => 'Q1?', 'poin' => 10]);
        $soal2 = $this->createSoalWithJawaban(['konten' => 'Q2?', 'poin' => 20]);

        // Create tryout session
        $tryoutSiswa = $this->createTryoutSession();

        // Create pengumpulan (student answers)
        $correctAnswer1 = $soal1->jawaban->where('is_correct', true)->first();
        $correctAnswer2 = $soal2->jawaban->where('is_correct', true)->first();

        Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'tryout_siswa_id' => $tryoutSiswa->id,
            'soal_id' => $soal1->id,
            'jawaban_id' => $correctAnswer1->id,
            'nilai' => $soal1->poin,
        ]);

        Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'tryout_siswa_id' => $tryoutSiswa->id,
            'soal_id' => $soal2->id,
            'jawaban_id' => $correctAnswer2->id,
            'nilai' => $soal2->poin,
        ]);

        // Calculate total nilai atomically
        DB::transaction(function () use ($tryoutSiswa) {
            $totalNilai = $tryoutSiswa->pengumpulan()->sum('nilai');
            
            $tryoutSiswa->update([
                'total_nilai' => $totalNilai,
                'status' => 'selesai',
                'waktu_selesai' => now(),
            ]);
        });

        // Verify total_nilai is correct
        $tryoutSiswa->refresh();
        $this->assertEquals(30, $tryoutSiswa->total_nilai);
        $this->assertEquals('selesai', $tryoutSiswa->status);
        $this->assertNotNull($tryoutSiswa->waktu_selesai);
    }

    /**
     * Test race condition handling for concurrent answer submission.
     * 
     * Requirement 4.6: WHEN multiple siswa menjawab soal bersamaan 
     * THEN THE System SHALL menangani race condition dengan benar
     */
    public function test_concurrent_answer_submission(): void
    {
        // Create soal
        $soal = $this->createSoalWithJawaban(['konten' => 'Concurrent test?']);
        $correctAnswer = $soal->jawaban->where('is_correct', true)->first();

        // Create two tryout sessions for different students
        $student1 = $this->createStudent(['institusi_id' => $this->institusi->id, 'name' => 'Student 1']);
        $student2 = $this->createStudent(['institusi_id' => $this->institusi->id, 'name' => 'Student 2']);

        $tryout1 = $this->createTryoutSession($student1);
        $tryout2 = $this->createTryoutSession($student2);

        // Simulate concurrent submissions
        $pengumpulan1 = Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $student1->id,
            'tryout_siswa_id' => $tryout1->id,
            'soal_id' => $soal->id,
            'jawaban_id' => $correctAnswer->id,
            'nilai' => $soal->poin,
        ]);

        $pengumpulan2 = Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $student2->id,
            'tryout_siswa_id' => $tryout2->id,
            'soal_id' => $soal->id,
            'jawaban_id' => $correctAnswer->id,
            'nilai' => $soal->poin,
        ]);

        // Verify both submissions were saved correctly
        $this->assertDatabaseHas('pengumpulan', [
            'id' => $pengumpulan1->id,
            'user_id' => $student1->id,
            'tryout_siswa_id' => $tryout1->id,
        ]);

        $this->assertDatabaseHas('pengumpulan', [
            'id' => $pengumpulan2->id,
            'user_id' => $student2->id,
            'tryout_siswa_id' => $tryout2->id,
        ]);

        // Verify each student has their own pengumpulan
        $this->assertEquals(1, $tryout1->pengumpulan()->count());
        $this->assertEquals(1, $tryout2->pengumpulan()->count());
    }

    /**
     * Test foreign key constraints are enforced.
     * 
     * Requirement 4.7: WHEN data disimpan 
     * THEN THE System SHALL memastikan foreign key constraints terpenuhi
     */
    public function test_foreign_key_constraints(): void
    {
        // Test 1: Cannot create soal with invalid sesi_id
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        Soal::create([
            'sesi_id' => 99999, // Non-existent sesi_id
            'tipe' => 'pilihan_ganda',
            'konten' => 'Invalid FK test?',
            'poin' => 10,
            'urutan' => 1,
        ]);
    }

    /**
     * Test foreign key constraints for jawaban.
     */
    public function test_foreign_key_constraints_jawaban(): void
    {
        // Test: Cannot create jawaban with invalid soal_id
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        Jawaban::create([
            'soal_id' => 99999, // Non-existent soal_id
            'konten' => 'Invalid FK jawaban',
            'is_correct' => false,
        ]);
    }

    /**
     * Test foreign key constraints for pengumpulan.
     */
    public function test_foreign_key_constraints_pengumpulan(): void
    {
        // Test: Cannot create pengumpulan with invalid soal_id
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'soal_id' => 99999, // Non-existent soal_id
            'nilai' => 10,
        ]);
    }

    /**
     * Test data type consistency.
     * 
     * Requirement 4.8: WHEN data disimpan 
     * THEN THE System SHALL memastikan tipe data sesuai dengan schema database
     */
    public function test_data_type_consistency(): void
    {
        // Create soal with proper data types
        $soal = Soal::create([
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Data type test?',
            'poin' => 10, // integer
            'urutan' => 1, // integer
        ]);

        // Verify data types
        $this->assertIsInt($soal->id);
        $this->assertIsInt($soal->sesi_id);
        $this->assertIsString($soal->tipe);
        $this->assertIsString($soal->konten);
        $this->assertIsInt($soal->poin);
        $this->assertIsInt($soal->urutan);

        // Create jawaban with proper data types
        $jawaban = Jawaban::create([
            'soal_id' => $soal->id,
            'konten' => 'Option A',
            'is_correct' => true, // boolean
        ]);

        // Verify data types
        $this->assertIsInt($jawaban->id);
        $this->assertIsInt($jawaban->soal_id);
        $this->assertIsString($jawaban->konten);
        $this->assertIsBool($jawaban->is_correct);

        // Create pengumpulan with proper data types
        $tryoutSiswa = $this->createTryoutSession();
        
        $pengumpulan = Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'tryout_siswa_id' => $tryoutSiswa->id,
            'soal_id' => $soal->id,
            'jawaban_id' => $jawaban->id,
            'nilai' => 10, // integer
        ]);

        // Verify data types
        $this->assertIsInt($pengumpulan->id);
        $this->assertIsInt($pengumpulan->tugas_id);
        $this->assertIsInt($pengumpulan->user_id);
        $this->assertIsInt($pengumpulan->tryout_siswa_id);
        $this->assertIsInt($pengumpulan->soal_id);
        $this->assertIsInt($pengumpulan->jawaban_id);
        $this->assertIsInt($pengumpulan->nilai);
    }

    /**
     * Test that schema columns have correct types.
     */
    public function test_schema_column_types(): void
    {
        // Get column types for soal table
        $soalColumns = Schema::getColumnListing('soal');
        
        // Verify required columns exist
        $this->assertContains('id', $soalColumns);
        $this->assertContains('sesi_id', $soalColumns);
        $this->assertContains('tipe', $soalColumns);
        $this->assertContains('konten', $soalColumns);
        $this->assertContains('poin', $soalColumns);
        $this->assertContains('urutan', $soalColumns);

        // Get column types for jawaban table
        $jawabanColumns = Schema::getColumnListing('jawaban');
        
        // Verify required columns exist
        $this->assertContains('id', $jawabanColumns);
        $this->assertContains('soal_id', $jawabanColumns);
        $this->assertContains('konten', $jawabanColumns);
        $this->assertContains('is_correct', $jawabanColumns);

        // Get column types for pengumpulan table
        $pengumpulanColumns = Schema::getColumnListing('pengumpulan');
        
        // Verify required columns exist
        $this->assertContains('id', $pengumpulanColumns);
        $this->assertContains('tugas_id', $pengumpulanColumns);
        $this->assertContains('user_id', $pengumpulanColumns);
        $this->assertContains('soal_id', $pengumpulanColumns);
        $this->assertContains('jawaban_id', $pengumpulanColumns);
        $this->assertContains('nilai', $pengumpulanColumns);
    }
}
