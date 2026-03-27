<?php

namespace Database\Factories;

use App\Models\Tugas;
use App\Models\Institusi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tugas>
 */
class TugasFactory extends Factory
{
    protected $model = Tugas::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $waktuMulai = fake()->dateTimeBetween('now', '+1 week');
        $waktuSelesai = fake()->dateTimeBetween($waktuMulai, '+2 weeks');

        return [
            'institusi_id' => Institusi::factory(),
            'user_id' => User::factory()->admin(),
            'judul' => fake()->sentence(3),
            'deskripsi' => fake()->paragraph(),
            'tipe' => 'ujian', // Changed from 'tryout' to 'ujian'
            'waktu_mulai' => $waktuMulai,
            'waktu_selesai' => $waktuSelesai,
            'durasi' => 90, // 90 minutes
            'status' => true,
            'cover_image' => null,
        ];
    }

    /**
     * Indicate that the tugas is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }

    /**
     * Indicate that the tugas is currently active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'waktu_mulai' => now()->subHour(),
            'waktu_selesai' => now()->addWeek(),
            'status' => true,
        ]);
    }

    /**
     * Indicate that the tugas has ended.
     */
    public function ended(): static
    {
        return $this->state(fn (array $attributes) => [
            'waktu_mulai' => now()->subWeek(),
            'waktu_selesai' => now()->subDay(),
            'status' => true,
        ]);
    }
}
