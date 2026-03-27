<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bundle extends Model
{
    use HasFactory;

    protected $table = 'bundles';

    protected $fillable = [
        'user_id',
        'nama',
        'deskripsi',
        'cover_image',
        'harga_normal',
        'harga_bundle',
        'discount_percent',
        'status',
        'enrollment_count',
        'valid_start',
        'valid_end',
    ];

    protected $casts = [
        'harga_normal' => 'decimal:2',
        'harga_bundle' => 'decimal:2',
        'status' => 'boolean',
        'discount_percent' => 'integer',
        'enrollment_count' => 'integer',
        'valid_start' => 'datetime',
        'valid_end' => 'datetime',
    ];

    // ──────────────── Relations ────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(BundleItem::class)->orderBy('urutan');
    }

    public function courses()
    {
        return $this->belongsToMany(Tugas::class, 'bundle_items', 'bundle_id', 'tugas_id')
            ->withPivot('urutan')
            ->orderBy('bundle_items.urutan');
    }

    // ──────────────── Accessors ────────────────

    public function getCoverUrlAttribute(): string
    {
        if (!$this->cover_image) {
            return asset('images/default-cover.png');
        }
        return asset('storage/' . $this->cover_image);
    }

    public function getFormattedHargaNormalAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga_normal, 0, ',', '.');
    }

    public function getFormattedHargaBundleAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga_bundle, 0, ',', '.');
    }

    public function getSavingsAttribute(): float
    {
        return max(0, (float) $this->harga_normal - (float) $this->harga_bundle);
    }

    // ──────────────── Helpers ────────────────

    /**
     * Recalculate harga_normal from all attached paid courses.
     */
    public function recalculateHargaNormal(): void
    {
        $total = $this->courses()->whereColumn('is_free', false)
            ->whereNotNull('price')
            ->sum('price');
        $this->harga_normal = $total;
        $this->save();
    }

    /**
     * Apply bundle discount to compute harga_bundle.
     */
    public function applyDiscount(int $percent): void
    {
        $this->discount_percent = $percent;
        $this->harga_bundle = round($this->harga_normal * (1 - $percent / 100), 2);
        $this->save();
    }
}
