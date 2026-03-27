<?php

namespace Database\Factories;

use App\Models\Pengumpulan;
use App\Models\Tugas;
use App\Models\User;
use App\Models\TryoutSiswa;
use App\Models\Soal;
use App\Models\Jawaban;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pengumpulan>
 */
class PengumpulanFactory extends Factory
{
    protected $model = Pengumpulan::class;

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
            'tryout_siswa_id' => TryoutSiswa::factory(),
            'soal_id' => Soal::factory(),
            'jawaban_id' => Jawaban::factory(),
            'jawaban_essay' => null,
            'nilai' => 10,
        ];
    }

    /**
     * Indicate that the pengumpulan is for an essay question.
     */
    public function essay(): static
    {
        return $this->state(fn (array $attributes) => [
            'jawaban_id' => null,
            'jawaban_essay' => fake()->paragraph(),
            'nilai' => 0, // Essay needs manual grading
        ]);
    }

    /**
     * Indicate that the pengumpulan is correct.
     */
    public function correct(): static
    {
        return $this->state(fn (array $attributes) => [
            'nilai' => 10,
        ]);
    }

    /**
     * Indicate that the pengumpulan is incorrect.
     */
    public function incorrect(): static
    {
        return $this->state(fn (array $attributes) => [
            'nilai' => 0,
        ]);
    }
}
