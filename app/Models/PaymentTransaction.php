<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;

    protected $table = 'payment_transactions';

    protected $fillable = [
        'order_id',
        'transaction_id',
        'external_id',
        'payment_type',
        'status',
        'gross_amount',
        'fraud_status',
        'raw_response',
        'signature_hash',
        'webhook_received_at',
        'qris_url',
        'qris_string',
        'qris_expires_at',
    ];

    protected $casts = [
        'gross_amount'        => 'decimal:2',
        'raw_response'        => 'array',
        'webhook_received_at' => 'datetime',
        'qris_expires_at'     => 'datetime',
    ];

    // ──────────────── Relations ────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // ──────────────── Helpers ────────────────

    /**
     * Verify Midtrans webhook signature.
     * SHA-512(order_id + status_code + gross_amount + server_key)
     */
    public static function verifySignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $incomingSignature
    ): bool {
        $serverKey = config('payment.midtrans.server_key');
        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        return hash_equals($expected, $incomingSignature);
    }

    public function isSettled(): bool
    {
        return in_array($this->status, ['settlement', 'capture']);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'settlement' => 'Sukses',
            'capture' => 'Ditangkap',
            'pending' => 'Pending',
            'deny' => 'Ditolak',
            'cancel' => 'Dibatalkan',
            'expire' => 'Kadaluarsa',
            'failure' => 'Gagal',
            'refund' => 'Refund',
            'partial_refund' => 'Refund Sebagian',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'settlement', 'capture' => 'success',
            'pending' => 'warning',
            'deny', 'failure' => 'danger',
            'cancel', 'expire' => 'secondary',
            'refund', 'partial_refund' => 'info',
            default => 'secondary',
        };
    }
}
