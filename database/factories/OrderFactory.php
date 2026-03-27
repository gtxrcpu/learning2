<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id'         => User::factory(),
            'order_code'      => 'ORD-' . strtoupper(Str::random(10)),
            'status'          => 'pending',
            'payment_method'  => 'qris',
            'payment_channel' => null,
            'total_amount'    => 200_000,
            'discount_amount' => 50_000,
            'final_amount'    => 150_000,
            'notes'           => null,
            'paid_at'         => null,
            'expired_at'      => now()->addHours(24),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => [
            'status'  => Order::STATUS_PAID,
            'paid_at' => now(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => 'pending',
        ]);
    }
}
