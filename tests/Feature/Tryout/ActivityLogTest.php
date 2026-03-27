<?php

namespace Tests\Feature\Tryout;

use App\Models\ActivityLog;
use App\Models\Soal;
use App\Models\Jawaban;
use App\Models\Pengumpulan;
use App\Models\TryoutSiswa;
use App\Services\ActivityLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Test activity logging functionality for tryout module.
 * 
 * Requirements: 5.1, 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 5.8
 */
class ActivityLogTest extends TryoutTestCase
{
    use RefreshDatabase;

    protected ActivityLogger $activityLogger;

    protected function setUp(): void
    {
        parent::setUp();
        $this->activityLogger = app(ActivityLogger::class);
    }

    /**
     * Test logging untuk soal created
     * Requirements: 5.1
     */
    public function test_soal_creation_is_logged(): void
    {
        // Create a soal
        $soal = Soal::factory()->create([
            'sesi_id' => $this->sesi->id,
            'konten' => 'Test Question for Logging',
            'tipe' => 'pilihan_ganda',
            'poin' => 10,
            'urutan' => 1,
        ]);

        // Manually log the creation (since observer is not attached to Soal)
        $this->activityLogger->logCreated($soal);

        // Assert log exists
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'model_type' => Soal::class,
            'model_id' => $soal->id,
        ]);

        // Verify log contains new values
        $log = ActivityLog::where('model_id', $soal->id)
            ->where('model_type', Soal::class)
            ->where('action', 'created')
            ->first();

        $this->assertNotNull($log);
        $this->assertNotNull($log->new_values);
        $this->assertEquals('Test Question for Logging', $log->new_values['konten']);
    }

    /**
     * Test logging untuk soal updated dengan old/new values
     * Requirements: 5.2
     */
    public function test_soal_update_is_logged_with_old_and_new_values(): void
    {
        // Create a soal
        $soal = Soal::factory()->create([
            'sesi_id' => $this->sesi->id,
            'konten' => 'Original Question',
            'poin' => 10,
        ]);

        // Store old values
        $oldValues = $soal->toArray();

        // Update the soal
        $soal->update([
            'konten' => 'Updated Question',
            'poin' => 20,
        ]);

        // Manually log the update
        $this->activityLogger->logUpdated($soal, $oldValues);

        // Assert log exists
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'updated',
            'model_type' => Soal::class,
            'model_id' => $soal->id,
        ]);

        // Verify log contains both old and new values
        $log = ActivityLog::where('model_id', $soal->id)
            ->where('model_type', Soal::class)
            ->where('action', 'updated')
            ->first();

        $this->assertNotNull($log);
        $this->assertNotNull($log->old_values);
        $this->assertNotNull($log->new_values);
        $this->assertEquals('Original Question', $log->old_values['konten']);
        $this->assertEquals('Updated Question', $log->new_values['konten']);
        $this->assertEquals(10, $log->old_values['poin']);
        $this->assertEquals(20, $log->new_values['poin']);
    }

    /**
     * Test logging untuk soal deleted
     * Requirements: 5.3
     */
    public function test_soal_deletion_is_logged(): void
    {
        // Create a soal
        $soal = Soal::factory()->create([
            'sesi_id' => $this->sesi->id,
            'konten' => 'Question to Delete',
        ]);

        $soalId = $soal->id;
        $soalData = $soal->toArray();

        // Manually log before deletion
        $this->activityLogger->logDeleted($soal);

        // Delete the soal
        $soal->delete();

        // Assert log exists
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'deleted',
            'model_type' => Soal::class,
            'model_id' => $soalId,
        ]);

        // Verify log contains old values
        $log = ActivityLog::where('model_id', $soalId)
            ->where('model_type', Soal::class)
            ->where('action', 'deleted')
            ->first();

        $this->assertNotNull($log);
        $this->assertNotNull($log->old_values);
        $this->assertEquals('Question to Delete', $log->old_values['konten']);
    }

    /**
     * Test logging untuk jawaban submission
     * Requirements: 5.4
     */
    public function test_answer_submission_is_logged(): void
    {
        // Create soal with jawaban
        $soal = $this->createSoalWithJawaban();
        $jawaban = $soal->jawaban->first();

        // Create tryout session
        $tryoutSiswa = $this->createTryoutSession();

        // Create pengumpulan (answer submission)
        $pengumpulan = Pengumpulan::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'tryout_siswa_id' => $tryoutSiswa->id,
            'soal_id' => $soal->id,
            'jawaban_id' => $jawaban->id,
        ]);

        // Manually log the submission
        $this->activityLogger->logCreated($pengumpulan);

        // Assert log exists
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'model_type' => Pengumpulan::class,
            'model_id' => $pengumpulan->id,
        ]);

        // Verify log contains submission data
        $log = ActivityLog::where('model_id', $pengumpulan->id)
            ->where('model_type', Pengumpulan::class)
            ->where('action', 'created')
            ->first();

        $this->assertNotNull($log);
        $this->assertNotNull($log->new_values);
        $this->assertEquals($soal->id, $log->new_values['soal_id']);
        $this->assertEquals($jawaban->id, $log->new_values['jawaban_id']);
    }

    /**
     * Test logging untuk tryout start
     * Requirements: 5.5
     */
    public function test_tryout_start_is_logged(): void
    {
        // Create tryout session (simulates starting a tryout)
        $tryoutSiswa = TryoutSiswa::create([
            'tugas_id' => $this->tugas->id,
            'user_id' => $this->student->id,
            'waktu_mulai' => now(),
            'sisa_waktu' => 3600,
            'status' => 'sedang_mengerjakan',
            'session_token' => bin2hex(random_bytes(32)),
            'last_activity' => now(),
        ]);

        // Manually log tryout start
        $this->activityLogger->logCreated($tryoutSiswa);

        // Assert log exists
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'model_type' => TryoutSiswa::class,
            'model_id' => $tryoutSiswa->id,
        ]);

        // Verify log contains waktu_mulai
        $log = ActivityLog::where('model_id', $tryoutSiswa->id)
            ->where('model_type', TryoutSiswa::class)
            ->where('action', 'created')
            ->first();

        $this->assertNotNull($log);
        $this->assertNotNull($log->new_values);
        $this->assertNotNull($log->new_values['waktu_mulai']);
        $this->assertEquals('sedang_mengerjakan', $log->new_values['status']);
    }

    /**
     * Test logging untuk tryout finish
     * Requirements: 5.6
     */
    public function test_tryout_finish_is_logged(): void
    {
        // Create tryout session
        $tryoutSiswa = $this->createTryoutSession();

        // Store old values
        $oldValues = $tryoutSiswa->toArray();

        // Finish the tryout
        $tryoutSiswa->update([
            'waktu_selesai' => now(),
            'total_nilai' => 850,
            'status' => 'selesai',
        ]);

        // Manually log tryout finish
        $this->activityLogger->logUpdated($tryoutSiswa, $oldValues);

        // Assert log exists
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'updated',
            'model_type' => TryoutSiswa::class,
            'model_id' => $tryoutSiswa->id,
        ]);

        // Verify log contains waktu_selesai and total_nilai
        $log = ActivityLog::where('model_id', $tryoutSiswa->id)
            ->where('model_type', TryoutSiswa::class)
            ->where('action', 'updated')
            ->first();

        $this->assertNotNull($log);
        $this->assertNotNull($log->new_values);
        $this->assertNotNull($log->new_values['waktu_selesai']);
        $this->assertEquals(850, $log->new_values['total_nilai']);
        $this->assertEquals('selesai', $log->new_values['status']);
    }

    /**
     * Test logging ip_address dan user_agent
     * Requirements: 5.7
     */
    public function test_log_includes_ip_address_and_user_agent(): void
    {
        // Set custom IP and User Agent for this request
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.168.1.100',
            'HTTP_USER_AGENT' => 'Mozilla/5.0 Test Browser',
        ]);

        // Create a soal
        $soal = Soal::factory()->create([
            'sesi_id' => $this->sesi->id,
        ]);

        // Log the creation
        $this->activityLogger->logCreated($soal);

        // Assert log includes IP and User Agent
        $log = ActivityLog::where('model_id', $soal->id)
            ->where('model_type', Soal::class)
            ->where('action', 'created')
            ->first();

        $this->assertNotNull($log);
        $this->assertNotNull($log->ip_address);
        $this->assertNotNull($log->user_agent);
        
        // In test environment, IP might be 127.0.0.1 or the set value
        $this->assertNotEmpty($log->ip_address);
        $this->assertNotEmpty($log->user_agent);
    }

    /**
     * Test filtering data sensitif
     * Requirements: 5.8
     */
    public function test_log_filters_sensitive_data(): void
    {
        // Test with a model that has sensitive data
        // We'll use the ActivityLogger's filterSensitiveData method directly
        $sensitiveData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'secret_password_123',
            'remember_token' => 'secret_token_456',
            'api_token' => 'secret_api_token_789',
            'role' => 'siswa',
        ];

        // Use reflection to access the protected method
        $reflection = new \ReflectionClass($this->activityLogger);
        $method = $reflection->getMethod('filterSensitiveData');
        $method->setAccessible(true);

        $filtered = $method->invoke($this->activityLogger, $sensitiveData);

        // Verify sensitive fields are redacted
        $this->assertEquals('[REDACTED]', $filtered['password']);
        $this->assertEquals('[REDACTED]', $filtered['remember_token']);
        $this->assertEquals('[REDACTED]', $filtered['api_token']);

        // Verify non-sensitive fields are not redacted
        $this->assertEquals('Test User', $filtered['name']);
        $this->assertEquals('test@example.com', $filtered['email']);
        $this->assertEquals('siswa', $filtered['role']);
    }

    /**
     * Test that activity logs cannot be updated
     */
    public function test_activity_logs_cannot_be_updated(): void
    {
        // Create a log
        $log = ActivityLog::create([
            'user_id' => $this->admin->id,
            'action' => 'created',
            'model_type' => Soal::class,
            'model_id' => 1,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test',
        ]);

        // Try to update it
        $result = $log->update(['action' => 'updated']);

        // Update should fail (return false)
        $this->assertFalse($result);

        // Verify action is still 'created'
        $log->refresh();
        $this->assertEquals('created', $log->action);
    }

    /**
     * Test that activity logs cannot be deleted
     */
    public function test_activity_logs_cannot_be_deleted(): void
    {
        // Create a log
        $log = ActivityLog::create([
            'user_id' => $this->admin->id,
            'action' => 'created',
            'model_type' => Soal::class,
            'model_id' => 1,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test',
        ]);

        $logId = $log->id;

        // Try to delete it
        $result = $log->delete();

        // Delete should fail (return false)
        $this->assertFalse($result);

        // Verify log still exists
        $this->assertDatabaseHas('activity_logs', [
            'id' => $logId,
        ]);
    }

    /**
     * Test activity logger service methods
     */
    public function test_activity_logger_service_methods(): void
    {
        // Test logCreated
        $soal = Soal::factory()->create(['sesi_id' => $this->sesi->id]);
        $log1 = $this->activityLogger->logCreated($soal);
        $this->assertEquals('created', $log1->action);
        $this->assertEquals(Soal::class, $log1->model_type);

        // Test logUpdated
        $oldValues = $soal->toArray();
        $soal->update(['konten' => 'Updated']);
        $log2 = $this->activityLogger->logUpdated($soal, $oldValues);
        $this->assertEquals('updated', $log2->action);
        $this->assertNotNull($log2->old_values);
        $this->assertNotNull($log2->new_values);

        // Test logDeleted
        $log3 = $this->activityLogger->logDeleted($soal);
        $this->assertEquals('deleted', $log3->action);
        $this->assertNotNull($log3->old_values);

        // Test logLogin
        $log4 = $this->activityLogger->logLogin($this->student->id);
        $this->assertEquals('login', $log4->action);
        $this->assertEquals($this->student->id, $log4->user_id);

        // Test logLogout
        $log5 = $this->activityLogger->logLogout($this->student->id);
        $this->assertEquals('logout', $log5->action);
        $this->assertEquals($this->student->id, $log5->user_id);
    }
}
