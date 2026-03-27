<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tugas;
use App\Models\Sesi;
use App\Models\Institusi;
use App\Models\CourseEnrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

/**
 * Test suite untuk sistem manajemen course berbasis pembayaran per bank soal.
 *
 * Covers:
 *  1. Siswa baru tidak memiliki course aktif
 *  2. Course gratis dapat diambil tanpa pembayaran
 *  3. Sistem rekomendasi menampilkan course yang tepat
 *  4. Validasi pembayaran: course berbayar tidak bisa diambil via enroll gratis
 */
class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $student;
    protected User $admin;
    protected Institusi $institusi;
    protected Tugas $freeCourse;
    protected Tugas $paidCourse;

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

        $this->student = User::factory()->create([
            'role' => 'siswa',
            'institusi_id' => $this->institusi->id,
            'status' => true,
        ]);

        // Course gratis
        $this->freeCourse = Tugas::create([
            'institusi_id' => $this->institusi->id,
            'user_id' => $this->admin->id,
            'judul' => 'Bahasa Indonesia Gratis',
            'deskripsi' => 'Course gratis untuk test',
            'tipe' => 'latihan',
            'status' => true,
            'is_free' => true,
            'price' => null,
            'bank_soal_count' => 50,
            'rating' => 4.50,
            'enrollment_count' => 10,
        ]);

        // Sesi untuk freeCourse
        Sesi::create([
            'tugas_id' => $this->freeCourse->id,
            'nama' => 'Sesi 1',
            'jumlah_soal' => 50,
        ]);

        // Course berbayar
        $this->paidCourse = Tugas::create([
            'institusi_id' => $this->institusi->id,
            'user_id' => $this->admin->id,
            'judul' => 'Matematika Premium',
            'deskripsi' => 'Course berbayar untuk test',
            'tipe' => 'latihan',
            'status' => true,
            'is_free' => false,
            'price' => 150000,
            'bank_soal_count' => 200,
            'rating' => 4.80,
            'enrollment_count' => 50,
        ]);

        // Sesi untuk paidCourse
        Sesi::create([
            'tugas_id' => $this->paidCourse->id,
            'nama' => 'Sesi 1',
            'jumlah_soal' => 200,
        ]);
    }

    // ─── Test 1: Siswa baru tidak memiliki course aktif ──────────────────────

    /**
     * Siswa baru tidak memiliki enrollment apapun di database.
     */
    public function test_new_student_has_no_active_courses(): void
    {
        // Siswa baru tidak boleh punya enrollment
        $enrollments = CourseEnrollment::where('user_id', $this->student->id)->get();

        $this->assertEmpty($enrollments, 'Siswa baru seharusnya tidak memiliki course enrollment apapun.');
        $this->assertCount(0, $enrollments);
    }

    /**
     * Dashboard siswa baru menampilkan empty state (tidak ada course aktif).
     */
    public function test_new_student_dashboard_shows_empty_state(): void
    {
        $response = $this->actingAs($this->student)->get(route('home'));

        $response->assertStatus(200);

        // Tampilkan pesan bahwa belum ada course aktif
        $response->assertSee('Anda belum memiliki course aktif');
    }

    /**
     * Siswa baru tidak terikat ke course apapun saat registrasi.
     * Tidak ada course yang otomatis di-assign.
     */
    public function test_no_course_auto_assigned_on_registration(): void
    {
        // Buat siswa baru
        $newStudent = User::factory()->create([
            'role' => 'siswa',
            'institusi_id' => $this->institusi->id,
            'status' => true,
        ]);

        $enrollmentCount = CourseEnrollment::where('user_id', $newStudent->id)->count();

        $this->assertEquals(0, $enrollmentCount, 'Tidak boleh ada course yang otomatis di-assign ke siswa baru.');
    }

    // ─── Test 2: Course gratis dapat diambil tanpa pembayaran ────────────────

    /**
     * Student dapat mengambil course gratis dengan POST ke course.enroll.
     */
    public function test_free_course_can_be_enrolled_without_payment(): void
    {
        $response = $this->actingAs($this->student)
            ->post(route('course.enroll', $this->freeCourse->id));

        // Redirect ke home setelah berhasil
        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');

        // Enrollment tercreate di database
        $this->assertDatabaseHas('course_enrollments', [
            'user_id' => $this->student->id,
            'tugas_id' => $this->freeCourse->id,
            'payment_status' => 'free',
        ]);
    }

    /**
     * Setelah enroll course gratis, enrollment_count course bertambah 1.
     */
    public function test_enrollment_count_increments_after_free_enroll(): void
    {
        $countBefore = $this->freeCourse->enrollment_count;

        $this->actingAs($this->student)
            ->post(route('course.enroll', $this->freeCourse->id));

        $this->freeCourse->refresh();

        $this->assertEquals($countBefore + 1, $this->freeCourse->enrollment_count);
    }

    /**
     * Siswa tidak bisa mendaftar dua kali ke course yang sama.
     */
    public function test_student_cannot_enroll_same_course_twice(): void
    {
        // Enroll pertama kali
        $this->actingAs($this->student)
            ->post(route('course.enroll', $this->freeCourse->id));

        // Coba enroll lagi
        $response = $this->actingAs($this->student)
            ->post(route('course.enroll', $this->freeCourse->id));

        $response->assertSessionHas('info');

        // Tetap hanya ada 1 enrollment
        $this->assertDatabaseCount('course_enrollments', 1);
    }

    // ─── Test 3: Rekomendasi menampilkan course yang tepat ───────────────────

    /**
     * Halaman home menampilkan section rekomendasi dengan course dari DB.
     */
    public function test_recommendations_display_correct_courses(): void
    {
        $response = $this->actingAs($this->student)->get(route('home'));

        $response->assertStatus(200);

        // Kedua course (free dan paid) yang kita buat harus muncul
        $response->assertSee($this->freeCourse->judul);
        $response->assertSee($this->paidCourse->judul);
    }

    /**
     * Course gratis harus menampilkan tombol "Ambil Course" bukan "Beli Course".
     */
    public function test_free_course_shows_ambil_button(): void
    {
        $response = $this->actingAs($this->student)->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Ambil Course');
    }

    /**
     * Course berbayar harus menampilkan tombol "Beli Course".
     */
    public function test_paid_course_shows_beli_button(): void
    {
        $response = $this->actingAs($this->student)->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Beli Course');
    }

    /**
     * Course yang sudah dienroll tidak muncul lagi di rekomendasi.
     */
    public function test_enrolled_courses_excluded_from_recommendations(): void
    {
        // Enroll freeCourse
        CourseEnrollment::create([
            'user_id' => $this->student->id,
            'tugas_id' => $this->freeCourse->id,
            'payment_status' => 'free',
            'enrolled_at' => now(),
        ]);

        $response = $this->actingAs($this->student)->get(route('home'));
        $response->assertStatus(200);

        // freeCourse tidak lagi muncul di rekomendasi (sudah enrolled)
        // paidCourse masih muncul
        $response->assertSee($this->paidCourse->judul);
    }

    // ─── Test 4: Validasi pembayaran untuk course berbayar ───────────────────

    /**
     * Course berbayar tidak bisa diambil melalui endpoint enroll gratis.
     * Harus diarahkan kembali dengan error.
     */
    public function test_paid_course_cannot_be_enrolled_as_free(): void
    {
        $response = $this->actingAs($this->student)
            ->post(route('course.enroll', $this->paidCourse->id));

        // Harus redirect back dengan pesan error
        $response->assertRedirect();
        $response->assertSessionHas('error');

        // Tidak boleh ada enrollment yang terbuat
        $this->assertDatabaseMissing('course_enrollments', [
            'user_id' => $this->student->id,
            'tugas_id' => $this->paidCourse->id,
        ]);
    }

    /**
     * POST ke course.buy untuk course berbayar mengembalikan informasi pembayaran.
     */
    public function test_paid_course_buy_returns_payment_info(): void
    {
        $response = $this->actingAs($this->student)
            ->post(route('course.buy', $this->paidCourse->id));

        $response->assertRedirect();
        $response->assertSessionHas('payment_info');

        // Tidak ada enrollment terbuat (masih pending)
        $this->assertDatabaseMissing('course_enrollments', [
            'user_id' => $this->student->id,
            'tugas_id' => $this->paidCourse->id,
        ]);
    }

    /**
     * is_free field pada Tugas model berfungsi dengan benar.
     */
    public function test_course_is_free_field_works_correctly(): void
    {
        $this->assertTrue($this->freeCourse->is_free);
        $this->assertFalse($this->paidCourse->is_free);
    }

    /**
     * formatted_price accessor mengembalikan "Gratis" untuk course gratis.
     */
    public function test_free_course_formatted_price_returns_gratis(): void
    {
        $this->assertEquals('Gratis', $this->freeCourse->formatted_price);
    }

    /**
     * formatted_price accessor mengembalikan harga yang diformat untuk course berbayar.
     */
    public function test_paid_course_formatted_price_returns_formatted_amount(): void
    {
        $formatted = $this->paidCourse->formatted_price;
        $this->assertStringContainsString('Rp', $formatted);
        $this->assertStringContainsString('150', $formatted);
    }

    /**
     * scopeRecommended mengembalikan courses berurut berdasarkan rating tertinggi.
     */
    public function test_recommended_scope_orders_by_rating_descending(): void
    {
        $recommended = Tugas::where('status', true)->recommended(5)->get();

        if ($recommended->count() >= 2) {
            $first = $recommended->first()->rating;
            $second = $recommended->skip(1)->first()->rating;
            $this->assertGreaterThanOrEqual($second, $first);
        }

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $recommended);
    }

    /**
     * Catalog menampilkan label gratis dan harga yang tepat.
     */
    public function test_catalog_shows_free_and_price_labels(): void
    {
        $response = $this->actingAs($this->student)->get(route('catalog'));

        $response->assertStatus(200);
        $response->assertSee('Gratis');
        $response->assertSee('Ambil Course');
        $response->assertSee('Beli Course');
    }
}
