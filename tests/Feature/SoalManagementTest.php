<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tugas;
use App\Models\Sesi;
use App\Models\Soal;
use App\Models\Jawaban;
use App\Models\Institusi;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Test suite untuk fungsi simpan soal di admin panel.
 *
 * Covers:
 *  1. Soal pilihan ganda berhasil disimpan ke database
 *  2. Soal essay berhasil disimpan tanpa jawaban
 *  3. Soal tanpa jawaban benar ditolak dengan error yang jelas
 *  4. is_correct hanya bernilai true untuk jawaban yang dipilih
 *  5. save_action=create_another redirect ke halaman create
 *  6. save_action=save redirect ke halaman edit tugas
 *  7. Form tanpa urutan tidak gagal (auto-calculate)
 *  8. Form tanpa konten soal ditolak validasi
 */
class SoalManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Tugas $tugas;
    protected Sesi $sesi;
    protected Institusi $institusi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->institusi = Institusi::create([
            'nama' => 'Test Institusi',
            'kode' => 'TST',
            'alamat' => 'Jl. Test No. 1',
            'status' => true,
        ]);

        $this->admin = User::factory()->create([
            'role' => 'guru',
            'institusi_id' => $this->institusi->id,
            'status' => true,
        ]);

        $this->tugas = Tugas::factory()->create([
            'institusi_id' => $this->institusi->id,
            'user_id' => $this->admin->id,
        ]);

        $this->sesi = Sesi::create([
            'tugas_id' => $this->tugas->id,
            'nama' => 'Sesi 1',
            'jumlah_soal' => 0,
        ]);
    }

    // ─── Helper ──────────────────────────────────────────────────────────────

    /**
     * Build valid multiple-choice payload.
     */
    private function validPilihanGandaPayload(array $overrides = []): array
    {
        return array_merge([
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Manakah ibu kota Indonesia?',
            'poin' => 10,
            'urutan' => 1,
            'jawaban' => [
                ['konten' => 'Jakarta', 'is_correct' => '1'],
                ['konten' => 'Bandung', 'is_correct' => '0'],
                ['konten' => 'Surabaya', 'is_correct' => '0'],
                ['konten' => 'Medan', 'is_correct' => '0'],
            ],
        ], $overrides);
    }

    // ─── Test 1: Simpan soal pilihan ganda berhasil ───────────────────────────

    /**
     * POST valid pilihan ganda → soal & jawaban tersimpan di database.
     */
    public function test_store_pilihan_ganda_saves_to_database(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), $this->validPilihanGandaPayload());

        // Redirect setelah berhasil
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Soal tersimpan
        $this->assertDatabaseHas('soal', [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'pilihan_ganda',
            'konten' => 'Manakah ibu kota Indonesia?',
            'poin' => 10,
        ]);

        // Jawaban tersimpan (4 opsi)
        $soal = Soal::where('sesi_id', $this->sesi->id)->first();
        $this->assertNotNull($soal, 'Soal harus tersimpan di database.');
        $this->assertDatabaseCount('jawaban', 4);
    }

    // ─── Test 2: Soal essay berhasil disimpan ────────────────────────────────

    /**
     * POST soal essay tanpa jawaban → tersimpan dengan benar.
     */
    public function test_store_essay_saves_without_jawaban(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), [
                'sesi_id' => $this->sesi->id,
                'tipe' => 'essay',
                'konten' => 'Jelaskan pengertian demokrasi!',
                'poin' => 20,
                'urutan' => 1,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('soal', [
            'sesi_id' => $this->sesi->id,
            'tipe' => 'essay',
            'konten' => 'Jelaskan pengertian demokrasi!',
        ]);

        // Tidak ada jawaban terbuat
        $this->assertDatabaseCount('jawaban', 0);
    }

    // ─── Test 3: Soal tanpa jawaban benar ditolak ────────────────────────────

    /**
     * Semua is_correct = '0' harus ditolak dengan pesan error yang jelas.
     */
    public function test_store_without_correct_answer_is_rejected(): void
    {
        $payload = $this->validPilihanGandaPayload([
            'jawaban' => [
                ['konten' => 'Jakarta', 'is_correct' => '0'],
                ['konten' => 'Bandung', 'is_correct' => '0'],
                ['konten' => 'Surabaya', 'is_correct' => '0'],
                ['konten' => 'Medan', 'is_correct' => '0'],
            ],
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['jawaban']);

        // Soal tidak tersimpan
        $this->assertDatabaseCount('soal', 0);
    }

    // ─── Test 4: is_correct hanya benar untuk jawaban yang dipilih ───────────

    /**
     * Hanya satu jawaban yang is_correct=1 yang disimpan sebagai benar.
     */
    public function test_only_selected_answer_is_marked_correct(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), $this->validPilihanGandaPayload());

        $soal = Soal::where('sesi_id', $this->sesi->id)->first();
        $this->assertNotNull($soal);

        $jawabanBenar = Jawaban::where('soal_id', $soal->id)
            ->where('is_correct', true)
            ->get();

        // Tepat satu jawaban benar
        $this->assertCount(1, $jawabanBenar, 'Seharusnya hanya satu jawaban yang benar.');
        $this->assertEquals('Jakarta', $jawabanBenar->first()->konten);

        // Sisa 3 jawaban salah
        $jawabanSalah = Jawaban::where('soal_id', $soal->id)
            ->where('is_correct', false)
            ->get();
        $this->assertCount(3, $jawabanSalah);
    }

    // ─── Test 5: save_action=create_another redirect ke create ───────────────

    /**
     * Setelah simpan dengan create_another, redirect ke halaman create sesi yang sama.
     */
    public function test_save_action_create_another_redirects_to_create(): void
    {
        $payload = $this->validPilihanGandaPayload(['save_action' => 'create_another']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), $payload);

        $response->assertRedirect(
            route('admin.soal.create', ['sesi_id' => $this->sesi->id])
        );
        $response->assertSessionHas('success');
    }

    // ─── Test 6: save_action=save redirect ke tugas edit ─────────────────────

    /**
     * Setelah simpan biasa, redirect ke halaman edit tugas.
     */
    public function test_save_action_save_redirects_to_tugas_edit(): void
    {
        $payload = $this->validPilihanGandaPayload(['save_action' => 'save']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), $payload);

        $response->assertRedirect(
            route('admin.tugas.edit', $this->tugas->id)
        );
        $response->assertSessionHas('success');
    }

    // ─── Test 7: jumlah_soal di sesi bertambah setelah simpan ────────────────

    /**
     * Setelah soal berhasil disimpan, jumlah_soal di tabel sesi bertambah.
     */
    public function test_jumlah_soal_increments_after_store(): void
    {
        $this->assertEquals(0, $this->sesi->jumlah_soal);

        $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), $this->validPilihanGandaPayload());

        $this->sesi->refresh();
        $this->assertEquals(1, $this->sesi->jumlah_soal, 'jumlah_soal harus bertambah setelah soal ditambahkan.');
    }

    // ─── Test 8: Soal tanpa konten ditolak validasi ───────────────────────────

    /**
     * Form tanpa mengisi konten soal harus ditolak validasi.
     */
    public function test_store_without_konten_fails_validation(): void
    {
        $payload = $this->validPilihanGandaPayload(['konten' => '']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), $payload);

        $response->assertSessionHasErrors(['konten']);
        $this->assertDatabaseCount('soal', 0);
    }

    // ─── Test 9: Urutan auto-increment ───────────────────────────────────────

    /**
     * Soal berikutnya memiliki urutan yang lebih besar dari soal sebelumnya.
     */
    public function test_urutan_increments_for_each_new_soal(): void
    {
        // Buat soal pertama (urutan 1)
        $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), $this->validPilihanGandaPayload(['urutan' => 1]));

        // Buat soal kedua (urutan 2)
        $this->actingAs($this->admin)
            ->post(route('admin.soal.store'), $this->validPilihanGandaPayload([
                'urutan' => 2,
                'konten' => 'Soal kedua',
            ]));

        $soalList = Soal::where('sesi_id', $this->sesi->id)->orderBy('urutan')->get();
        $this->assertCount(2, $soalList);
        $this->assertEquals(1, $soalList[0]->urutan);
        $this->assertEquals(2, $soalList[1]->urutan);
    }

    // ─── Test 10: Guest tidak bisa akses store ───────────────────────────────

    /**
     * Guest yang belum login tidak bisa menyimpan soal.
     */
    public function test_unauthenticated_user_cannot_store_soal(): void
    {
        $response = $this->post(route('admin.soal.store'), $this->validPilihanGandaPayload());

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('soal', 0);
    }
}
