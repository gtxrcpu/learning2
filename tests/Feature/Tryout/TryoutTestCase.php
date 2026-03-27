<?php

namespace Tests\Feature\Tryout;

use Tests\TestCase;
use App\Models\Institusi;
use App\Models\User;
use App\Models\Tugas;
use App\Models\Sesi;
use App\Models\Soal;
use App\Models\Jawaban;
use App\Models\TryoutSiswa;

/**
 * Base test case for Tryout module testing.
 * Provides common setup and helper methods for all tryout tests.
 */
abstract class TryoutTestCase extends TestCase
{
    protected Institusi $institusi;
    protected User $admin;
    protected User $student;
    protected Tugas $tugas;
    protected Sesi $sesi;

    /**
     * Setup common test data for tryout tests.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Create base test data
        $this->institusi = $this->createInstitusi();
        $this->admin = $this->createAdmin(['institusi_id' => $this->institusi->id]);
        $this->student = $this->createStudent(['institusi_id' => $this->institusi->id]);
        $this->tugas = $this->createTugas([
            'institusi_id' => $this->institusi->id,
            'user_id' => $this->admin->id,
        ]);
        $this->sesi = $this->createSesi(['tugas_id' => $this->tugas->id]);
    }

    /**
     * Create a complete soal with jawaban.
     */
    protected function createSoalWithJawaban(array $soalAttributes = [], int $jawabanCount = 4): Soal
    {
        $soal = Soal::factory()->create(array_merge([
            'sesi_id' => $this->sesi->id,
        ], $soalAttributes));

        // Create jawaban
        for ($i = 0; $i < $jawabanCount; $i++) {
            Jawaban::factory()->create([
                'soal_id' => $soal->id,
                'konten' => "Option " . chr(65 + $i), // A, B, C, D
                'is_correct' => $i === 0, // First option is correct
            ]);
        }

        // Update jumlah_soal in sesi
        $this->sesi->increment('jumlah_soal');

        return $soal->fresh(['jawaban']);
    }

    /**
     * Create multiple soal with jawaban.
     */
    protected function createMultipleSoal(int $count = 5, int $jawabanPerSoal = 4): array
    {
        $soalList = [];
        for ($i = 0; $i < $count; $i++) {
            $soalList[] = $this->createSoalWithJawaban([
                'urutan' => $i + 1,
            ], $jawabanPerSoal);
        }
        return $soalList;
    }

    /**
     * Create a tryout session for a student.
     */
    protected function createTryoutSession(?User $student = null, ?Tugas $tugas = null): TryoutSiswa
    {
        return TryoutSiswa::factory()->inProgress()->create([
            'tugas_id' => $tugas ? $tugas->id : $this->tugas->id,
            'user_id' => $student ? $student->id : $this->student->id,
        ]);
    }

    /**
     * Assert that activity log exists for given action.
     */
    protected function assertActivityLogged(string $action, string $modelType, ?int $modelId = null): void
    {
        $query = $this->assertDatabaseHas('activity_logs', [
            'action' => $action,
            'model_type' => $modelType,
        ]);

        if ($modelId !== null) {
            $this->assertDatabaseHas('activity_logs', [
                'action' => $action,
                'model_type' => $modelType,
                'model_id' => $modelId,
            ]);
        }
    }

    /**
     * Assert that jumlah_soal in sesi matches actual count.
     */
    protected function assertJumlahSoalCorrect(?Sesi $sesi = null): void
    {
        $sesi = $sesi ?? $this->sesi;
        $actualCount = $sesi->soal()->count();
        $this->assertEquals(
            $actualCount,
            $sesi->jumlah_soal,
            "Jumlah soal mismatch: expected {$actualCount}, got {$sesi->jumlah_soal}"
        );
    }

    /**
     * Create test Excel file content for bulk upload.
     */
    protected function createBulkUploadExcelContent(array $questions): string
    {
        // This would create actual Excel content in real implementation
        // For now, return a placeholder
        return 'Excel content placeholder';
    }

    /**
     * Create test CSV file content for bulk upload.
     */
    protected function createBulkUploadCsvContent(array $questions): string
    {
        $csv = "Pertanyaan|Opsi A|Opsi B|Opsi C|Opsi D|Opsi E|Kunci Jawaban|Poin\n";
        foreach ($questions as $q) {
            $csv .= implode('|', [
                $q['pertanyaan'],
                $q['opsi_a'] ?? '',
                $q['opsi_b'] ?? '',
                $q['opsi_c'] ?? '',
                $q['opsi_d'] ?? '',
                $q['opsi_e'] ?? '',
                $q['kunci'],
                $q['poin'] ?? 10,
            ]) . "\n";
        }
        return $csv;
    }
}
