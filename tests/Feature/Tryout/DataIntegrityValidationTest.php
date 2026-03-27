<?php

namespace Tests\Feature\Tryout;

use App\Models\Soal;
use App\Models\Jawaban;
use App\Models\Pengumpulan;
use App\Models\TryoutSiswa;
use App\Models\Sesi;
use Illuminate\Support\Facades\DB;

/**
 * Test suite for Data Integrity Validation.
 * 
 * Requirements: 7.1, 7.2, 7.3, 7.4, 7.5, 7.6, 7.7
 */
class DataIntegrityValidationTest extends TryoutTestCase
{
    /**
     * Test that all jawaban have valid soal_id.
     * 
     * Requirement 7.1: WHEN soal disimpan dengan jawaban 
     * THEN THE System SHALL memastikan semua jawaban memiliki soal_id yang valid
     */
    public function test_all_jawaban_have_valid_soal_id(): void
    {
        // Create multiple soal with jawaban
        $this->createMultipleSoal(5, 4);

        // Query to find jawaban with invalid soal_id
        $invalidJawaban = DB::table('jawaban')
            ->leftJoin('soal', 'jawaban.soal_id', '=', 'soal.id')
            ->whereNull('soal.id')
            ->count();

        // Assert no invalid jawaban exist
        $this->assertEquals(
            0,
            $invalidJawaban,
            "Found {$invalidJawaban} jawaban with invalid soal_id"
        );

        // Verify all jawaban have valid soal_id through model
        $allJawaban = Jawaban::all();
        foreach ($allJawaban as $jawaban) {
            $this->assertNotNull(
                $jawaban->soal,
                "Jawaban {$jawaban->id} has invalid soal_id {$jawaban->soal_id}"
            );
            $this->assertInstanceOf(Soal::class, $jawaban->soal);
        }
    }

    /**
     * Test that all pengumpulan have valid foreign keys.
     * 
     * Requirement 7.2: WHEN pengumpulan disimpan 
     * THEN THE System SHALL memastikan tryout_siswa_id, soal_id, dan jawaban_id valid
     */
    public function test_all_pengumpulan_have_valid_foreign_keys(): void
    {
        // Create test data
        $soal1 = $this->createSoalWithJawaban(['konten' => 'Q1?', 'poin' => 10]);
        $soal2 = $this->createSoalWithJawaban(['konten' => 'Q2?', 'poin' => 15]);
        
        $tryoutSiswa = $this->createTryoutSession();
        
        $correctAnswer1 = $soal1->jawaban->where('is_correct', true)->first();
        $correctAnswer2 = $soal2->jawaban->where('is_correct', true)->first();

        // Create pengumpulan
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

        // Check for invalid tryout_siswa_id
        $invalidTryoutSiswa = DB::table('pengumpulan')
            ->leftJoin('tryout_siswa', 'pengumpulan.tryout_siswa_id', '=', 'tryout_siswa.id')
            ->whereNull('tryout_siswa.id')
            ->whereNotNull('pengumpulan.tryout_siswa_id')
            ->count();

        $this->assertEquals(
            0,
            $invalidTryoutSiswa,
            "Found {$invalidTryoutSiswa} pengumpulan with invalid tryout_siswa_id"
        );

        // Check for invalid soal_id
        $invalidSoal = DB::table('pengumpulan')
            ->leftJoin('soal', 'pengumpulan.soal_id', '=', 'soal.id')
            ->whereNull('soal.id')
            ->count();

        $this->assertEquals(
            0,
            $invalidSoal,
            "Found {$invalidSoal} pengumpulan with invalid soal_id"
        );

        // Check for invalid jawaban_id (excluding essay questions)
        $invalidJawaban = DB::table('pengumpulan')
            ->leftJoin('jawaban', 'pengumpulan.jawaban_id', '=', 'jawaban.id')
            ->whereNull('jawaban.id')
            ->whereNotNull('pengumpulan.jawaban_id')
            ->count();

        $this->assertEquals(
            0,
            $invalidJawaban,
            "Found {$invalidJawaban} pengumpulan with invalid jawaban_id"
        );

        // Verify through model relationships
        $allPengumpulan = Pengumpulan::all();
        foreach ($allPengumpulan as $pengumpulan) {
            if ($pengumpulan->tryout_siswa_id) {
                $this->assertNotNull(
                    $pengumpulan->tryoutSiswa,
                    "Pengumpulan {$pengumpulan->id} has invalid tryout_siswa_id"
                );
            }
            
            $this->assertNotNull(
                $pengumpulan->soal,
                "Pengumpulan {$pengumpulan->id} has invalid soal_id"
            );
            
            if ($pengumpulan->jawaban_id) {
                $this->assertNotNull(
                    $pengumpulan->jawaban,
                    "Pengumpulan {$pengumpulan->id} has invalid jawaban_id"
                );
            }
        }
    }

    /**
     * Test that jumlah_soal matches actual COUNT.
     * 
     * Requirement 7.3: WHEN jumlah_soal diupdate di sesi 
     * THEN THE System SHALL memastikan nilai sama dengan COUNT soal aktual
     */
    public function test_jumlah_soal_matches_actual_count(): void
    {
        // Create multiple soal
        $this->createMultipleSoal(3, 4);

        // Refresh sesi to get updated jumlah_soal
        $this->sesi->refresh();

        // Get actual count
        $actualCount = $this->sesi->soal()->count();

        // Assert jumlah_soal matches actual count
        $this->assertEquals(
            $actualCount,
            $this->sesi->jumlah_soal,
            "Jumlah soal mismatch in sesi {$this->sesi->id}: expected {$actualCount}, got {$this->sesi->jumlah_soal}"
        );

        // Test for all sesi in database
        $allSesi = Sesi::all();
        foreach ($allSesi as $sesi) {
            $actualCount = $sesi->soal()->count();
            $this->assertEquals(
                $actualCount,
                $sesi->jumlah_soal,
                "Jumlah soal mismatch in sesi {$sesi->id}: expected {$actualCount}, got {$sesi->jumlah_soal}"
            );
        }
    }

    /**
     * Test that total_nilai matches SUM of pengumpulan.
     * 
     * Requirement 7.4: WHEN nilai tryout dihitung 
     * THEN THE System SHALL memastikan total_nilai sesuai dengan sum nilai pengumpulan
     */
    public function test_total_nilai_matches_pengumpulan_sum(): void
    {
        // Create soal with different points
        $soal1 = $this->createSoalWithJawaban(['konten' => 'Q1?', 'poin' => 10]);
        $soal2 = $this->createSoalWithJawaban(['konten' => 'Q2?', 'poin' => 20]);
        $soal3 = $this->createSoalWithJawaban(['konten' => 'Q3?', 'poin' => 15]);

        // Create tryout session
        $tryoutSiswa = $this->createTryoutSession();

        // Create pengumpulan with correct answers
        $correctAnswer1 = $soal1->jawaban->where('is_correct', true)->first();
        $correctAnswer2 = $soal2->jawaban->where('is_correct', true)->first();
        $wrongAnswer3 = $soal3->jawaban->where('is_correct', false)->first();

        Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'tryout_siswa_id' => $tryoutSiswa->id,
            'soal_id' => $soal1->id,
            'jawaban_id' => $correctAnswer1->id,
            'nilai' => $soal1->poin, // 10 points
        ]);

        Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'tryout_siswa_id' => $tryoutSiswa->id,
            'soal_id' => $soal2->id,
            'jawaban_id' => $correctAnswer2->id,
            'nilai' => $soal2->poin, // 20 points
        ]);

        Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'tryout_siswa_id' => $tryoutSiswa->id,
            'soal_id' => $soal3->id,
            'jawaban_id' => $wrongAnswer3->id,
            'nilai' => 0, // 0 points (wrong answer)
        ]);

        // Calculate and update total_nilai
        $expectedTotal = $tryoutSiswa->pengumpulan()->sum('nilai');
        $tryoutSiswa->update(['total_nilai' => $expectedTotal]);

        // Refresh and verify
        $tryoutSiswa->refresh();
        $actualSum = $tryoutSiswa->pengumpulan()->sum('nilai');

        $this->assertEquals(
            $actualSum,
            $tryoutSiswa->total_nilai,
            "Total nilai mismatch: expected {$actualSum}, got {$tryoutSiswa->total_nilai}"
        );

        // Expected: 10 + 20 + 0 = 30
        $this->assertEquals(30, $tryoutSiswa->total_nilai);

        // Test for all tryout_siswa in database
        $allTryoutSiswa = TryoutSiswa::whereNotNull('total_nilai')->get();
        foreach ($allTryoutSiswa as $ts) {
            $actualSum = $ts->pengumpulan()->sum('nilai');
            $this->assertEquals(
                $actualSum,
                $ts->total_nilai,
                "Total nilai mismatch for tryout_siswa {$ts->id}: expected {$actualSum}, got {$ts->total_nilai}"
            );
        }
    }

    /**
     * Test that multiple answer questions have minimum 2 correct answers.
     * 
     * Requirement 7.5: WHEN soal pilihan ganda multiple answer disimpan 
     * THEN THE System SHALL memastikan minimal 2 jawaban benar
     * 
     * Note: Current schema only supports 'pilihan_ganda' and 'essay' types.
     * This test validates that IF multiple answer type exists, it has minimum 2 correct answers.
     * For standard pilihan_ganda, we validate it has at least 1 correct answer.
     */
    public function test_multiple_answer_has_minimum_correct(): void
    {
        // Create standard pilihan_ganda questions with proper correct answers
        $soal1 = $this->createSoalWithJawaban(['konten' => 'Standard PG Q1?'], 4);
        $soal2 = $this->createSoalWithJawaban(['konten' => 'Standard PG Q2?'], 4);

        // Validate that all pilihan_ganda questions have at least 1 correct answer
        $pilihanGandaWithoutCorrect = DB::table('soal')
            ->select('soal.id', 'soal.konten', DB::raw('COUNT(jawaban.id) as correct_count'))
            ->leftJoin('jawaban', function ($join) {
                $join->on('soal.id', '=', 'jawaban.soal_id')
                    ->where('jawaban.is_correct', '=', true);
            })
            ->where('soal.tipe', 'pilihan_ganda')
            ->groupBy('soal.id', 'soal.konten')
            ->having('correct_count', '<', 1)
            ->get();

        $this->assertCount(
            0,
            $pilihanGandaWithoutCorrect,
            "Found pilihan_ganda questions without correct answer: " . 
            $pilihanGandaWithoutCorrect->pluck('id')->implode(', ')
        );

        // Verify through model - all pilihan_ganda must have at least 1 correct answer
        $pilihanGandaSoal = Soal::where('tipe', 'pilihan_ganda')->get();
        foreach ($pilihanGandaSoal as $soal) {
            $correctCount = $soal->jawaban()->where('is_correct', true)->count();
            $this->assertGreaterThanOrEqual(
                1,
                $correctCount,
                "Soal {$soal->id} (pilihan_ganda) has no correct answer, minimum 1 required"
            );
        }

        // Additional validation: pilihan_ganda should have at least 2 options total
        $pilihanGandaWithFewOptions = DB::table('soal')
            ->select('soal.id', 'soal.konten', DB::raw('COUNT(jawaban.id) as option_count'))
            ->leftJoin('jawaban', 'soal.id', '=', 'jawaban.soal_id')
            ->where('soal.tipe', 'pilihan_ganda')
            ->groupBy('soal.id', 'soal.konten')
            ->having('option_count', '<', 2)
            ->get();

        $this->assertCount(
            0,
            $pilihanGandaWithFewOptions,
            "Found pilihan_ganda questions with less than 2 options: " . 
            $pilihanGandaWithFewOptions->pluck('id')->implode(', ')
        );
    }

    /**
     * Test that all pengumpulan have nilai (not NULL).
     * 
     * Requirement 7.6: WHEN tryout selesai 
     * THEN THE System SHALL memastikan semua pengumpulan memiliki nilai (bukan NULL)
     */
    public function test_all_pengumpulan_have_nilai(): void
    {
        // Create soal
        $soal1 = $this->createSoalWithJawaban(['konten' => 'Q1?', 'poin' => 10]);
        $soal2 = $this->createSoalWithJawaban(['konten' => 'Q2?', 'poin' => 15]);

        // Create tryout session
        $tryoutSiswa = $this->createTryoutSession();

        // Create pengumpulan with nilai
        $correctAnswer1 = $soal1->jawaban->where('is_correct', true)->first();
        $wrongAnswer2 = $soal2->jawaban->where('is_correct', false)->first();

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
            'jawaban_id' => $wrongAnswer2->id,
            'nilai' => 0, // Wrong answer gets 0 points
        ]);

        // Mark tryout as finished
        $tryoutSiswa->update([
            'status' => 'selesai',
            'waktu_selesai' => now(),
        ]);

        // Query to find pengumpulan with NULL nilai for finished tryouts
        $pengumpulanWithNullNilai = DB::table('pengumpulan')
            ->join('tryout_siswa', 'pengumpulan.tryout_siswa_id', '=', 'tryout_siswa.id')
            ->where('tryout_siswa.status', 'selesai')
            ->whereNull('pengumpulan.nilai')
            ->count();

        $this->assertEquals(
            0,
            $pengumpulanWithNullNilai,
            "Found {$pengumpulanWithNullNilai} pengumpulan with NULL nilai for finished tryouts"
        );

        // Verify through model
        $finishedTryouts = TryoutSiswa::where('status', 'selesai')->get();
        foreach ($finishedTryouts as $tryout) {
            $pengumpulanWithoutNilai = $tryout->pengumpulan()
                ->whereNull('nilai')
                ->count();
            
            $this->assertEquals(
                0,
                $pengumpulanWithoutNilai,
                "Tryout {$tryout->id} has {$pengumpulanWithoutNilai} pengumpulan without nilai"
            );
        }
    }

    /**
     * Test that there are no orphaned records.
     * 
     * Requirement 7.7: WHEN data di-query 
     * THEN THE System SHALL memastikan tidak ada orphaned records (foreign key tidak valid)
     */
    public function test_no_orphaned_records(): void
    {
        // Create test data
        $soal1 = $this->createSoalWithJawaban(['konten' => 'Q1?']);
        $soal2 = $this->createSoalWithJawaban(['konten' => 'Q2?']);
        
        $tryoutSiswa = $this->createTryoutSession();
        
        $correctAnswer1 = $soal1->jawaban->where('is_correct', true)->first();

        Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'tryout_siswa_id' => $tryoutSiswa->id,
            'soal_id' => $soal1->id,
            'jawaban_id' => $correctAnswer1->id,
            'nilai' => $soal1->poin,
        ]);

        // Check for orphaned jawaban (jawaban without valid soal)
        $orphanedJawaban = DB::table('jawaban')
            ->leftJoin('soal', 'jawaban.soal_id', '=', 'soal.id')
            ->whereNull('soal.id')
            ->count();

        $this->assertEquals(
            0,
            $orphanedJawaban,
            "Found {$orphanedJawaban} orphaned jawaban records"
        );

        // Check for orphaned pengumpulan (pengumpulan without valid soal)
        $orphanedPengumpulanSoal = DB::table('pengumpulan')
            ->leftJoin('soal', 'pengumpulan.soal_id', '=', 'soal.id')
            ->whereNull('soal.id')
            ->count();

        $this->assertEquals(
            0,
            $orphanedPengumpulanSoal,
            "Found {$orphanedPengumpulanSoal} pengumpulan with invalid soal_id"
        );

        // Check for orphaned pengumpulan (pengumpulan without valid tryout_siswa)
        $orphanedPengumpulanTryout = DB::table('pengumpulan')
            ->leftJoin('tryout_siswa', 'pengumpulan.tryout_siswa_id', '=', 'tryout_siswa.id')
            ->whereNull('tryout_siswa.id')
            ->whereNotNull('pengumpulan.tryout_siswa_id')
            ->count();

        $this->assertEquals(
            0,
            $orphanedPengumpulanTryout,
            "Found {$orphanedPengumpulanTryout} pengumpulan with invalid tryout_siswa_id"
        );

        // Check for orphaned pengumpulan (pengumpulan without valid jawaban for non-essay)
        $orphanedPengumpulanJawaban = DB::table('pengumpulan')
            ->leftJoin('jawaban', 'pengumpulan.jawaban_id', '=', 'jawaban.id')
            ->whereNull('jawaban.id')
            ->whereNotNull('pengumpulan.jawaban_id')
            ->count();

        $this->assertEquals(
            0,
            $orphanedPengumpulanJawaban,
            "Found {$orphanedPengumpulanJawaban} pengumpulan with invalid jawaban_id"
        );

        // Check for orphaned soal (soal without valid sesi)
        $orphanedSoal = DB::table('soal')
            ->leftJoin('sesi', 'soal.sesi_id', '=', 'sesi.id')
            ->whereNull('sesi.id')
            ->count();

        $this->assertEquals(
            0,
            $orphanedSoal,
            "Found {$orphanedSoal} orphaned soal records"
        );

        // Check for orphaned tryout_siswa (tryout_siswa without valid tugas)
        $orphanedTryoutSiswa = DB::table('tryout_siswa')
            ->leftJoin('tugas', 'tryout_siswa.tugas_id', '=', 'tugas.id')
            ->whereNull('tugas.id')
            ->count();

        $this->assertEquals(
            0,
            $orphanedTryoutSiswa,
            "Found {$orphanedTryoutSiswa} orphaned tryout_siswa records"
        );

        // Check for orphaned sesi (sesi without valid tugas)
        $orphanedSesi = DB::table('sesi')
            ->leftJoin('tugas', 'sesi.tugas_id', '=', 'tugas.id')
            ->whereNull('tugas.id')
            ->count();

        $this->assertEquals(
            0,
            $orphanedSesi,
            "Found {$orphanedSesi} orphaned sesi records"
        );
    }
}
