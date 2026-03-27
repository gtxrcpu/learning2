<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'orderable_type',
        'orderable_id',
        'name',
        'quantity',
        'unit_price',
        'discount_amount',
        'subtotal',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'quantity' => 'integer',
    ];

    // ──────────────── Relations ────────────────

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Polymorphic: resolves to Tugas or Bundle.
     */
    public function orderable()
    {
        return $this->morphTo();
    }

    // ──────────────── Accessors ────────────────

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->unit_price, 0, ',', '.');
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->subtotal, 0, ',', '.');
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->orderable_type) {
            'App\Models\Bundle' => 'fa-layer-group',
            default => 'fa-graduation-cap',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->orderable_type) {
            'App\Models\Bundle' => 'Bundle / Paket',
            default => 'Course',
        };
    }
}
