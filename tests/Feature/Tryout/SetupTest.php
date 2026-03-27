<?php

namespace Tests\Feature\Tryout;

/**
 * Test to verify test environment setup is working correctly.
 */
class SetupTest extends TryoutTestCase
{
    /**
     * Test that database migrations run successfully.
     */
    public function test_database_migrations_run_successfully(): void
    {
        // Check that key tables exist
        $this->assertDatabaseHas('institusi', ['id' => $this->institusi->id]);
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
        $this->assertDatabaseHas('tugas', ['id' => $this->tugas->id]);
        $this->assertDatabaseHas('sesi', ['id' => $this->sesi->id]);
    }

    /**
     * Test that factories create valid data.
     */
    public function test_factories_create_valid_data(): void
    {
        $this->assertNotNull($this->institusi);
        $this->assertNotNull($this->admin);
        $this->assertNotNull($this->student);
        $this->assertNotNull($this->tugas);
        $this->assertNotNull($this->sesi);

        $this->assertEquals('guru', $this->admin->role);
        $this->assertEquals('siswa', $this->student->role);
        $this->assertEquals($this->institusi->id, $this->admin->institusi_id);
        $this->assertEquals($this->institusi->id, $this->student->institusi_id);
    }

    /**
     * Test that helper methods work correctly.
     */
    public function test_helper_methods_work(): void
    {
        $soal = $this->createSoalWithJawaban();
        
        $this->assertNotNull($soal);
        $this->assertEquals($this->sesi->id, $soal->sesi_id);
        $this->assertCount(4, $soal->jawaban);
        $this->assertEquals(1, $this->sesi->fresh()->jumlah_soal);
    }

    /**
     * Test that fake storage is configured.
     */
    public function test_fake_storage_is_configured(): void
    {
        $image = $this->createTestImage('test.jpg');
        
        $this->assertNotNull($image);
        $this->assertEquals('test.jpg', $image->getClientOriginalName());
    }

    /**
     * Test that authentication helpers work.
     */
    public function test_authentication_helpers_work(): void
    {
        $this->actingAsAdmin($this->admin);
        $this->assertAuthenticatedAs($this->admin);

        $this->actingAsStudent($this->student);
        $this->assertAuthenticatedAs($this->student);
    }

    /**
     * Test that performance measurement works.
     */
    public function test_performance_measurement_works(): void
    {
        $time = $this->measureTime(function () {
            usleep(100000); // Sleep for 0.1 seconds
        });

        $this->assertGreaterThan(0.09, $time);
        $this->assertLessThan(0.2, $time);
    }
}
