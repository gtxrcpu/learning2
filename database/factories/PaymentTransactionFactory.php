<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PaymentTransactionFactory extends Factory
{
    protected $model = PaymentTransaction::class;

    public function definition(): array
    {
        return [
            'order_id'        => Order::factory(),
            'transaction_id'  => 'TXN-' . strtoupper(Str::random(12)),
            'external_id'     => 'EXT-' . strtoupper(Str::random(10)),
            'payment_type'    => 'qris',
            'status'          => 'pending',
            'gross_amount'    => 150_000,
            'fraud_status'    => null,
            'raw_response'    => ['provider' => 'mock'],
            'signature_hash'  => null,
            'qris_string'     => 'MOCK_QRIS_' . strtoupper(Str::random(20)),
            'qris_url'        => null,
            'qris_expires_at' => now()->addMinutes(15),
            'webhook_received_at' => null,
        ];
    }

    public function settled(): static
    {
        return $this->state(fn () => [
            'status'             => 'settlement',
            'webhook_received_at' => now(),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'status'          => 'expire',
            'qris_expires_at' => now()->subMinute(),
        ]);
    }
}
