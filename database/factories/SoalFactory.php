<?php

namespace Database\Factories;

use App\Models\Soal;
use App\Models\Sesi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Soal>
 */
class SoalFactory extends Factory
{
    protected $model = Soal::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sesi_id' => Sesi::factory(),
            'tipe' => 'pilihan_ganda',
            'konten' => fake()->sentence() . '?',
            'poin' => 10,
            'urutan' => 1,
            'image_path' => null,
        ];
    }

    /**
     * Indicate that the soal is essay type.
     */
    public function essay(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipe' => 'essay',
        ]);
    }

    /**
     * Indicate that the soal is multiple choice.
     */
    public function multipleChoice(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipe' => 'pilihan_ganda',
        ]);
    }

    /**
     * Indicate that the soal has an image.
     */
    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image_path' => 'questions/test-image.jpg',
        ]);
    }
}
