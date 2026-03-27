<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Institusi;
use App\Models\Tugas;
use App\Models\Sesi;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    /**
     * Setup the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Configure fake storage for file uploads
        Storage::fake('public');
        Storage::fake('local');
        
        // Clear cache before each test
        $this->artisan('cache:clear');
    }

    /**
     * Create a test institusi.
     */
    protected function createInstitusi(array $attributes = []): Institusi
    {
        return Institusi::factory()->create($attributes);
    }

    /**
     * Create a test admin user (guru).
     */
    protected function createAdmin(array $attributes = []): User
    {
        $institusi = $attributes['institusi_id'] ?? null;
        if (!$institusi) {
            $institusi = $this->createInstitusi()->id;
        }

        return User::factory()->admin()->create(array_merge([
            'institusi_id' => $institusi,
        ], $attributes));
    }

    /**
     * Create a test student user (siswa).
     */
    protected function createStudent(array $attributes = []): User
    {
        $institusi = $attributes['institusi_id'] ?? null;
        if (!$institusi) {
            $institusi = $this->createInstitusi()->id;
        }

        return User::factory()->siswa()->create(array_merge([
            'institusi_id' => $institusi,
        ], $attributes));
    }

    /**
     * Create a test tugas (tryout).
     */
    protected function createTugas(array $attributes = []): Tugas
    {
        if (!isset($attributes['institusi_id'])) {
            $attributes['institusi_id'] = $this->createInstitusi()->id;
        }
        if (!isset($attributes['user_id'])) {
            $attributes['user_id'] = $this->createAdmin(['institusi_id' => $attributes['institusi_id']])->id;
        }

        return Tugas::factory()->create($attributes);
    }

    /**
     * Create a test sesi.
     */
    protected function createSesi(array $attributes = []): Sesi
    {
        if (!isset($attributes['tugas_id'])) {
            $attributes['tugas_id'] = $this->createTugas()->id;
        }

        return Sesi::factory()->create($attributes);
    }

    /**
     * Act as an authenticated user.
     */
    protected function actingAsAdmin(?User $user = null): self
    {
        $user = $user ?? $this->createAdmin();
        return $this->actingAs($user);
    }

    /**
     * Act as an authenticated student.
     */
    protected function actingAsStudent(?User $user = null): self
    {
        $user = $user ?? $this->createStudent();
        return $this->actingAs($user);
    }

    /**
     * Measure execution time of a callable.
     */
    protected function measureTime(callable $callback): float
    {
        $start = microtime(true);
        $callback();
        return microtime(true) - $start;
    }

    /**
     * Assert response time is under threshold.
     */
    protected function assertResponseTimeUnder(float $threshold, callable $callback, string $message = ''): void
    {
        $time = $this->measureTime($callback);
        $this->assertLessThan(
            $threshold,
            $time,
            $message ?: "Response time {$time}s exceeded threshold {$threshold}s"
        );
    }

    /**
     * Create test file for upload testing.
     */
    protected function createTestFile(string $name, string $content = 'test content', string $mimeType = 'text/plain')
    {
        return \Illuminate\Http\UploadedFile::fake()->createWithContent($name, $content);
    }

    /**
     * Create test image for upload testing.
     */
    protected function createTestImage(string $name = 'test.jpg', int $width = 100, int $height = 100)
    {
        return \Illuminate\Http\UploadedFile::fake()->image($name, $width, $height);
    }
}
