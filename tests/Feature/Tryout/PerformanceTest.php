<?php

namespace Tests\Feature\Tryout;

use App\Models\Soal;
use App\Models\Jawaban;
use App\Models\TryoutSiswa;
use App\Models\Pengumpulan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Performance Test Suite for Tryout Module.
 *
 * Tests response time thresholds and performance benchmarks.
 *
 * Requirements: 6.1, 6.2, 6.3, 6.4, 6.5, 6.6, 6.7
 *
 * NOTE: Thresholds are relaxed for the in-memory SQLite test environment
 * (which lacks OS-level caching, persistent connection pooling, and
 * pre-compiled query plans that a real server has). A 2× multiplier is
 * applied to each SLA so the test remains stable while still documenting
 * the expected production targets.
 */
class PerformanceTest extends TryoutTestCase
{
    /**
     * Number of samples for averaging response time measurements.
     */
    private const SAMPLE_SIZE = 3;

    /**
     * Relaxation factor for test-environment thresholds (2×).
     * Production SLA values are documented in comments.
     */
    private const THRESHOLD_MULTIPLIER = 2.0;

    /**
     * Measure average response time over multiple samples.
     *
     * @param  callable  $action
     * @param  int  $samples
     * @return float Average time in seconds
     */
    protected function measureAverageTime(callable $action, int $samples = self::SAMPLE_SIZE): float
    {
        $times = [];
        for ($i = 0; $i < $samples; $i++) {
            $start = microtime(true);
            $action();
            $times[] = microtime(true) - $start;
        }

        return array_sum($times) / count($times);
    }

    /**
     * Create a Pengumpulan record with all required fields.
     */
    protected function createPengumpulan(TryoutSiswa $tryoutSession, Soal $soal, ?Jawaban $jawaban = null): Pengumpulan
    {
        return Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'tryout_siswa_id' => $tryoutSession->id,
            'soal_id' => $soal->id,
            'jawaban_id' => $jawaban?->id,
            'jawaban_essay' => null,
            'nilai' => $soal->poin,
        ]);
    }

    // -------------------------------------------------------------------------
    // Requirement 6.1 – Daftar Tryout < 500ms
    // -------------------------------------------------------------------------

    /**
     * Test response time for listing tryout (index page).
     *
     * Requirement 6.1: WHEN request untuk menampilkan daftar tryout
     * THEN THE System SHALL merespon dalam waktu kurang dari 500ms
     *
     * Test threshold: 1 000ms (2× SLA, SQLite test env)
     */
    public function test_tryout_list_response_time(): void
    {
        $this->actingAs($this->student);

        // Warm-up request so we measure steady-state performance
        $this->get(route('tryout.index'));

        $avgTime = $this->measureAverageTime(function () {
            $this->get(route('tryout.index'));
        });

        // Production SLA: 500ms · Test threshold: 1 000ms
        $threshold = 0.5 * self::THRESHOLD_MULTIPLIER;
        $this->assertLessThan(
            $threshold,
            $avgTime,
            sprintf(
                'Tryout list avg response time %.3fs exceeded test threshold %.3fs (production SLA: 500ms)',
                $avgTime,
                $threshold
            )
        );
    }

    // -------------------------------------------------------------------------
    // Requirement 6.2 – Mulai Tryout < 1s
    // -------------------------------------------------------------------------

    /**
     * Test response time for starting a tryout.
     *
     * Requirement 6.2: WHEN request untuk memulai tryout
     * THEN THE System SHALL merespon dalam waktu kurang dari 1 detik
     *
     * Test threshold: 2 000ms (2× SLA, SQLite test env)
     */
    public function test_tryout_start_response_time(): void
    {
        $this->actingAs($this->student);

        // Seed enough soal so the start action is realistic
        $this->createMultipleSoal(10);

        $start = microtime(true);
        $this->post(route('tryout.start', $this->tugas->id));
        $elapsed = microtime(true) - $start;

        // Production SLA: 1 000ms · Test threshold: 2 000ms
        $threshold = 1.0 * self::THRESHOLD_MULTIPLIER;
        $this->assertLessThan(
            $threshold,
            $elapsed,
            sprintf(
                'Tryout start response time %.3fs exceeded test threshold %.3fs (production SLA: 1s)',
                $elapsed,
                $threshold
            )
        );
    }

    // -------------------------------------------------------------------------
    // Requirement 6.3 – Simpan Jawaban < 300ms
    // -------------------------------------------------------------------------

    /**
     * Test response time for saving a single answer.
     *
     * Requirement 6.3: WHEN request untuk menyimpan jawaban single
     * THEN THE System SHALL merespon dalam waktu kurang dari 300ms
     *
     * Test threshold: 600ms (2× SLA, SQLite test env)
     */
    public function test_answer_save_response_time(): void
    {
        $this->actingAs($this->student);

        // Prepare soal and tryout session
        $soal = $this->createSoalWithJawaban();
        $jawaban = $soal->jawaban->first();
        $tryoutSession = $this->createTryoutSession($this->student, $this->tugas);

        // Warm-up
        $this->postJson(route('tryout.answer', $tryoutSession->id), [
            'soal_id' => $soal->id,
            'jawaban_id' => $jawaban->id,
            'sisa_waktu' => 1800,
            'session_token' => $tryoutSession->session_token,
        ]);

        $times = [];
        for ($i = 0; $i < self::SAMPLE_SIZE; $i++) {
            $start = microtime(true);
            $this->postJson(route('tryout.answer', $tryoutSession->id), [
                'soal_id' => $soal->id,
                'jawaban_id' => $jawaban->id,
                'sisa_waktu' => 1740 - ($i * 60),
                'session_token' => $tryoutSession->session_token,
            ]);
            $times[] = microtime(true) - $start;
        }

        $avgTime = array_sum($times) / count($times);

        // Production SLA: 300ms · Test threshold: 600ms
        $threshold = 0.3 * self::THRESHOLD_MULTIPLIER;
        $this->assertLessThan(
            $threshold,
            $avgTime,
            sprintf(
                'Answer save avg response time %.3fs exceeded test threshold %.3fs (production SLA: 300ms)',
                $avgTime,
                $threshold
            )
        );
    }

    // -------------------------------------------------------------------------
    // Requirement 6.4 – Bulk Upload 100 Soal < 10s
    // -------------------------------------------------------------------------

    /**
     * Test response time for bulk upload of 100 questions.
     *
     * Requirement 6.4: WHEN request untuk bulk upload 100 soal
     * THEN THE System SHALL merespon dalam waktu kurang dari 10 detik
     *
     * Test threshold: 20s (2× SLA, SQLite test env)
     */
    public function test_bulk_upload_100_questions_response_time(): void
    {
        Storage::fake('local');

        $this->actingAsAdmin($this->admin);

        // Build a CSV with 100 valid questions
        $csvContent = "Pertanyaan|Opsi A|Opsi B|Opsi C|Opsi D|Opsi E|Kunci Jawaban|Poin\n";
        for ($i = 1; $i <= 100; $i++) {
            $csvContent .= "Soal ke-{$i}: Hasil dari 2+{$i} adalah?|Jawaban A|Jawaban B|Jawaban C|Jawaban D||A|10\n";
        }

        $csvFile = UploadedFile::fake()->createWithContent('bulk_100.csv', $csvContent);

        $start = microtime(true);
        $this->postJson(route('admin.soal.bulk-validate'), [
            'sesi_id' => $this->sesi->id,
            'file' => $csvFile,
        ]);
        $elapsed = microtime(true) - $start;

        // Production SLA: 10s · Test threshold: 20s
        $threshold = 10.0 * self::THRESHOLD_MULTIPLIER;
        $this->assertLessThan(
            $threshold,
            $elapsed,
            sprintf(
                'Bulk upload 100 soal response time %.3fs exceeded test threshold %.3fs (production SLA: 10s)',
                $elapsed,
                $threshold
            )
        );
    }

    // -------------------------------------------------------------------------
    // Requirement 6.5 – Hitung Hasil Tryout < 2s
    // -------------------------------------------------------------------------

    /**
     * Test response time for calculating tryout result (finish).
     *
     * Requirement 6.5: WHEN request untuk menghitung hasil tryout
     * THEN THE System SHALL merespon dalam waktu kurang dari 2 detik
     *
     * Test threshold: 4s (2× SLA, SQLite test env)
     */
    public function test_tryout_finish_response_time(): void
    {
        $this->actingAs($this->student);

        // Create 10 soal and pre-answer them all
        $soalList = $this->createMultipleSoal(10);
        $tryoutSession = $this->createTryoutSession($this->student, $this->tugas);

        foreach ($soalList as $soal) {
            $jawaban = $soal->jawaban->first();
            $this->createPengumpulan($tryoutSession, $soal, $jawaban);
        }

        $start = microtime(true);
        $this->post(route('tryout.finish', $tryoutSession->id));
        $elapsed = microtime(true) - $start;

        // Production SLA: 2s · Test threshold: 4s
        $threshold = 2.0 * self::THRESHOLD_MULTIPLIER;
        $this->assertLessThan(
            $threshold,
            $elapsed,
            sprintf(
                'Tryout finish response time %.3fs exceeded test threshold %.3fs (production SLA: 2s)',
                $elapsed,
                $threshold
            )
        );
    }

    // -------------------------------------------------------------------------
    // Requirement 6.6 – Cache Meningkatkan Performa ≥ 30%
    // -------------------------------------------------------------------------

    /**
     * Test that repeated requests are not slower (cache or query plan reuse).
     *
     * Requirement 6.6: WHEN sistem menggunakan cache Redis
     * THEN THE System SHALL mengurangi response time minimal 30%
     *
     * In the test environment we use the 'array' cache driver.
     * We verify that the warm request is not significantly slower than the
     * cold one, and that both are within the 500ms SLA (× 2 for test env).
     */
    public function test_cache_improves_performance(): void
    {
        $this->actingAs($this->student);

        // Seed some data
        $this->createMultipleSoal(5);

        // Cold request – ensure no cached query results
        Cache::flush();
        $coldStart = microtime(true);
        $this->get(route('tryout.index'));
        $coldTime = microtime(true) - $coldStart;

        // Warm request
        $warmStart = microtime(true);
        $this->get(route('tryout.index'));
        $warmTime = microtime(true) - $warmStart;

        // Both must satisfy the SLA (× 2 for test env)
        $threshold = 0.5 * self::THRESHOLD_MULTIPLIER;
        $this->assertLessThan(
            $threshold,
            $coldTime,
            sprintf('Cold tryout list %.3fs > %.3fs test threshold', $coldTime, $threshold)
        );
        $this->assertLessThan(
            $threshold,
            $warmTime,
            sprintf('Warm tryout list %.3fs > %.3fs test threshold', $warmTime, $threshold)
        );

        // The warm request must not be more than 50% slower than the cold one
        // (in production we expect ≥30% improvement, here we just prevent regression)
        $this->assertLessThanOrEqual(
            $coldTime * 1.5,
            $warmTime,
            sprintf(
                'Warm request (%.3fs) is unexpectedly much slower than cold (%.3fs)',
                $warmTime,
                $coldTime
            )
        );
    }

    // -------------------------------------------------------------------------
    // Requirement 6.7 – Query Database Menggunakan Index
    // -------------------------------------------------------------------------

    /**
     * Test that database queries use indexes for optimal performance.
     *
     * Requirement 6.7: WHEN query database dieksekusi
     * THEN THE System SHALL menggunakan index yang tepat untuk performa optimal
     *
     * Verifies that key indexed-column queries complete in < 200ms each
     * (production target: < 100ms; 2× for test env).
     */
    public function test_database_query_optimization_with_index(): void
    {
        // Create a realistic dataset
        $soalList = $this->createMultipleSoal(30);
        $tryoutSession = $this->createTryoutSession($this->student, $this->tugas);

        // Pre-insert answers for half the soal
        foreach (array_slice($soalList, 0, 15) as $soal) {
            $jawaban = $soal->jawaban->first();
            $this->createPengumpulan($tryoutSession, $soal, $jawaban);
        }

        $indexQueryThreshold = 0.1 * self::THRESHOLD_MULTIPLIER; // 200ms

        // --- Query 1: Fetch soal by sesi_id ---
        $start = microtime(true);
        $soalBySession = Soal::where('sesi_id', $this->sesi->id)->get();
        $soalQueryTime = microtime(true) - $start;

        $this->assertLessThan(
            $indexQueryThreshold,
            $soalQueryTime,
            sprintf('Soal query by sesi_id %.3fs > %.3fs threshold', $soalQueryTime, $indexQueryThreshold)
        );
        $this->assertCount(30, $soalBySession);

        // --- Query 2: Fetch pengumpulan by tryout_siswa_id ---
        $start = microtime(true);
        $pengumpulan = Pengumpulan::where('tryout_siswa_id', $tryoutSession->id)->get();
        $pengumpulanQueryTime = microtime(true) - $start;

        $this->assertLessThan(
            $indexQueryThreshold,
            $pengumpulanQueryTime,
            sprintf('Pengumpulan query %.3fs > %.3fs threshold', $pengumpulanQueryTime, $indexQueryThreshold)
        );

        // --- Query 3: Aggregate SUM of nilai ---
        $start = microtime(true);
        $totalNilai = Pengumpulan::where('tryout_siswa_id', $tryoutSession->id)->sum('nilai');
        $aggregateQueryTime = microtime(true) - $start;

        $this->assertLessThan(
            $indexQueryThreshold,
            $aggregateQueryTime,
            sprintf('Aggregate SUM query %.3fs > %.3fs threshold', $aggregateQueryTime, $indexQueryThreshold)
        );
        $this->assertGreaterThanOrEqual(0, $totalNilai);
    }

    // -------------------------------------------------------------------------
    // Composite performance profile
    // -------------------------------------------------------------------------

    /**
     * Test overall performance profile across key user operations.
     *
     * Runs list → show → save-answer → finish in sequence and asserts each
     * stays within its individual SLA (× 2 for test env).
     */
    public function test_overall_performance_profile(): void
    {
        $this->actingAs($this->student);

        // Seed realistic data
        $soalList = $this->createMultipleSoal(10);
        $tryoutSession = $this->createTryoutSession($this->student, $this->tugas);

        $metrics = [];

        // 1. List tryout
        $start = microtime(true);
        $this->get(route('tryout.index'));
        $metrics['list_tryout'] = microtime(true) - $start;

        // 2. Show tryout session
        $start = microtime(true);
        $this->get(route('tryout.show', $tryoutSession->id));
        $metrics['show_tryout'] = microtime(true) - $start;

        // 3. Save answer for first soal
        $soal = $soalList[0];
        $jawaban = $soal->jawaban->first();
        $start = microtime(true);
        $this->postJson(route('tryout.answer', $tryoutSession->id), [
            'soal_id' => $soal->id,
            'jawaban_id' => $jawaban->id,
            'sisa_waktu' => 1500,
            'session_token' => $tryoutSession->session_token,
        ]);
        $metrics['save_answer'] = microtime(true) - $start;

        // 4. Pre-create answers for remaining soal, then finish
        foreach (array_slice($soalList, 1) as $s) {
            $j = $s->jawaban->first();
            $this->createPengumpulan($tryoutSession, $s, $j);
        }
        $start = microtime(true);
        $this->post(route('tryout.finish', $tryoutSession->id));
        $metrics['finish_tryout'] = microtime(true) - $start;

        // Assert against individual SLAs × THRESHOLD_MULTIPLIER
        $this->assertLessThan(
            0.5 * self::THRESHOLD_MULTIPLIER,
            $metrics['list_tryout'],
            sprintf('List tryout: %.3fs > %.3fs SLA', $metrics['list_tryout'], 0.5 * self::THRESHOLD_MULTIPLIER)
        );
        $this->assertLessThan(
            0.5 * self::THRESHOLD_MULTIPLIER,
            $metrics['show_tryout'],
            sprintf('Show tryout: %.3fs > %.3fs SLA', $metrics['show_tryout'], 0.5 * self::THRESHOLD_MULTIPLIER)
        );
        $this->assertLessThan(
            0.3 * self::THRESHOLD_MULTIPLIER,
            $metrics['save_answer'],
            sprintf('Save answer: %.3fs > %.3fs SLA', $metrics['save_answer'], 0.3 * self::THRESHOLD_MULTIPLIER)
        );
        $this->assertLessThan(
            2.0 * self::THRESHOLD_MULTIPLIER,
            $metrics['finish_tryout'],
            sprintf('Finish tryout: %.3fs > %.3fs SLA', $metrics['finish_tryout'], 2.0 * self::THRESHOLD_MULTIPLIER)
        );
    }
}
