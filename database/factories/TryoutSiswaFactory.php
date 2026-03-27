<?php

namespace Database\Factories;

use App\Models\TryoutSiswa;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TryoutSiswa>
 */
class TryoutSiswaFactory extends Factory
{
    protected $model = TryoutSiswa::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tugas_id' => Tugas::factory(),
            'user_id' => User::factory()->siswa(),
            'waktu_mulai' => now(),
            'waktu_selesai' => null,
            'sisa_waktu' => 5400, // 90 minutes in seconds
            'total_nilai' => null,
            'status' => 'sedang_mengerjakan',
            'session_token' => Str::random(64),
            'last_activity' => now(),
            'state' => [],
        ];
    }

    /**
     * Indicate that the tryout is in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sedang_mengerjakan',
            'waktu_mulai' => now()->subMinutes(30),
            'waktu_selesai' => null,
            'sisa_waktu' => 3600,
            'total_nilai' => null,
        ]);
    }

    /**
     * Indicate that the tryout is finished.
     */
    public function finished(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'selesai',
            'waktu_mulai' => now()->subHour(),
            'waktu_selesai' => now(),
            'sisa_waktu' => 0,
            'total_nilai' => fake()->randomFloat(2, 0, 100),
        ]);
    }

    /**
     * Indicate that the tryout has not started yet.
     */
    public function notStarted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'belum_mulai',
            'waktu_mulai' => null,
            'waktu_selesai' => null,
            'sisa_waktu' => 5400,
            'total_nilai' => null,
        ]);
    }
}
