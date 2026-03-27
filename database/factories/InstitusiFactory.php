<?php

namespace Database\Factories;

use App\Models\Institusi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Institusi>
 */
class InstitusiFactory extends Factory
{
    protected $model = Institusi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->company(),
            'kode' => strtoupper(fake()->unique()->lexify('???')),
            'alamat' => fake()->address(),
            'logo' => null,
            'status' => true,
        ];
    }

    /**
     * Indicate that the institusi is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }
}
