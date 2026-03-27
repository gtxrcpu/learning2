<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Refund extends Model
{
    protected $table = 'refunds';

    protected $fillable = [
        'order_id',
        'midtrans_transaction_id',
        'refund_key',
        'amount',
        'is_full_refund',
        'reason',
        'status',
        'midtrans_response',
        'admin_id',
        'processed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_full_refund' => 'boolean',
        'midtrans_response' => 'array',
        'processed_at' => 'datetime',
    ];

    // ──────────────── Boot ────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Refund $refund) {
            if (empty($refund->refund_key)) {
                $refund->refund_key = 'REF-' . strtoupper(Str::random(16));
            }
        });
    }

    // ──────────────── Relations ────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // ──────────────── Accessors ────────────────

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->amount, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Proses',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'failed' => 'Gagal',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'success',
            'pending' => 'warning',
            'rejected', 'failed' => 'danger',
            default => 'secondary',
        };
    }
}
