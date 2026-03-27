<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'order_code',
        'total_amount',
        'discount_amount',
        'final_amount',
        'status',
        'payment_method',
        'payment_channel',
        'payment_receipt',
        'payment_bank',
        'snap_token',
        'notes',
        'paid_at',
        'expired_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_Verifying = 'verifying';
    const STATUS_PAID = 'paid';
    const STATUS_FAILED = 'failed';
    const STATUS_EXPIRED = 'expired';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_REFUNDED = 'refunded';
    const STATUS_PARTIAL_REFUND = 'partial_refund';

    // ──────────────── Boot ────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Order $order) {
            if (empty($order->order_code)) {
                $order->order_code = static::generateOrderCode();
            }
            if (empty($order->expired_at)) {
                $order->expired_at = now()->addHours(
                    config('payment.expiry_hours', 24)
                );
            }
        });
    }

    public static function generateOrderCode(): string
    {
        do {
            $code = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (static::where('order_code', $code)->exists());

        return $code;
    }

    // ──────────────── Relations ────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions()
    {
        return $this->hasMany(PaymentTransaction::class)->latest();
    }

    public function latestTransaction()
    {
        return $this->hasOne(PaymentTransaction::class)->latest();
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    // ──────────────── Scopes ────────────────

    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }
    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }
    public function scopeExpired($query)
    {
        return $query->where('status', self::STATUS_EXPIRED);
    }

    // ──────────────── Accessors ────────────────

    public function getIsPaidAttribute(): bool
    {
        return in_array($this->status, [self::STATUS_PAID, self::STATUS_PARTIAL_REFUND]);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->status === self::STATUS_EXPIRED ||
            ($this->status === self::STATUS_PENDING &&
                $this->expired_at && now()->gt($this->expired_at));
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'verifying' => 'Sedang Diverifikasi',
            'paid' => 'Lunas',
            'failed' => 'Gagal',
            'expired' => 'Kadaluarsa',
            'cancelled' => 'Dibatalkan',
            'refunded' => 'Dikembalikan',
            'partial_refund' => 'Refund Sebagian',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'paid' => 'success',
            'verifying' => 'info',
            'pending' => 'warning',
            'failed' => 'danger',
            'expired' => 'secondary',
            'cancelled' => 'secondary',
            'refunded' => 'info',
            'partial_refund' => 'info',
            default => 'secondary',
        };
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->final_amount, 0, ',', '.');
    }

    public function getFormattedDiscountAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->discount_amount, 0, ',', '.');
    }

    public function getRefundedAmountAttribute(): float
    {
        return (float) $this->refunds()->where('status', 'approved')->sum('amount');
    }
}
