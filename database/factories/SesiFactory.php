<?php

namespace Database\Factories;

use App\Models\Sesi;
use App\Models\Tugas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sesi>
 */
class SesiFactory extends Factory
{
    protected $model = Sesi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tugas_id' => Tugas::factory(),
            'nama' => fake()->words(3, true),
            'jumlah_soal' => 0,
        ];
    }

    /**
     * Indicate that the sesi has questions.
     */
    public function withQuestions(int $count = 10): static
    {
        return $this->state(fn (array $attributes) => [
            'jumlah_soal' => $count,
        ]);
    }
}
