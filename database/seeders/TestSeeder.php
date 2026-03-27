<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Institusi;
use App\Models\User;
use App\Models\Tugas;
use App\Models\Sesi;
use App\Models\Soal;
use App\Models\Jawaban;

class TestSeeder extends Seeder
{
    /**
     * Run the database seeds for testing.
     */
    public function run(): void
    {
        // Create test institusi
        $institusi = Institusi::factory()->create([
            'nama' => 'Test Institution',
            'kode' => 'TEST',
        ]);

        // Create test admin user
        $admin = User::factory()->admin()->create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'institusi_id' => $institusi->id,
        ]);

        // Create test student users
        $students = User::factory()->siswa()->count(5)->create([
            'institusi_id' => $institusi->id,
        ]);

        // Create test tugas
        $tugas = Tugas::factory()->active()->create([
            'institusi_id' => $institusi->id,
            'user_id' => $admin->id,
            'judul' => 'Test Tryout',
        ]);

        // Create test sesi
        $sesi = Sesi::factory()->create([
            'tugas_id' => $tugas->id,
            'nama' => 'Test Session',
            'jumlah_soal' => 0,
        ]);

        // Create test soal with jawaban
        for ($i = 1; $i <= 5; $i++) {
            $soal = Soal::factory()->create([
                'sesi_id' => $sesi->id,
                'konten' => "Test Question {$i}?",
                'urutan' => $i,
            ]);

            // Create 4 jawaban for each soal
            for ($j = 1; $j <= 4; $j++) {
                Jawaban::factory()->create([
                    'soal_id' => $soal->id,
                    'konten' => "Option {$j}",
                    'is_correct' => $j === 1, // First option is correct
                ]);
            }
        }

        // Update jumlah_soal in sesi
        $sesi->update(['jumlah_soal' => 5]);
    }
}
