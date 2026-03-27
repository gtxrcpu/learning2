<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'institusi_id',
        'user_id',
        'judul',
        'deskripsi',
        'tipe',
        'waktu_mulai',
        'waktu_selesai',
        'durasi',
        'status',
        'cover_image',
        'is_free',
        'price',
        'discount_percent',
        'discount_price',
        'discount_start',
        'discount_end',
        'bank_soal_count',
        'rating',
        'enrollment_count',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'discount_start' => 'datetime',
        'discount_end' => 'datetime',
        'status' => 'boolean',
        'is_free' => 'boolean',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'discount_percent' => 'integer',
        'rating' => 'decimal:2',
        'bank_soal_count' => 'integer',
        'enrollment_count' => 'integer',
    ];

    // ──────────────── Relations ────────────────

    public function institusi()
    {
        return $this->belongsTo(Institusi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sesi()
    {
        return $this->hasMany(Sesi::class);
    }

    public function pengumpulan()
    {
        return $this->hasMany(Pengumpulan::class);
    }

    public function tryoutSiswa()
    {
        return $this->hasMany(TryoutSiswa::class);
    }

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function coupons()
    {
        return $this->hasMany(Coupon::class);
    }

    // ──────────────── Scopes ────────────────

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function scopePaid($query)
    {
        return $query->where('is_free', false);
    }

    public function scopePopular($query)
    {
        return $query->orderByDesc('enrollment_count');
    }

    public function scopeTopRated($query)
    {
        return $query->orderByDesc('rating');
    }

    /**
     * Scope for recommendation: top by rating, then popularity.
     */
    public function scopeRecommended($query, int $limit = 5)
    {
        return $query
            ->where('status', true)
            ->orderByDesc('rating')
            ->orderByDesc('enrollment_count')
            ->take($limit);
    }

    // ──────────────── Accessors ────────────────

    /**
     * Get the full URL for the cover image.
     */
    public function getCoverUrlAttribute(): string
    {
        if (!$this->cover_image) {
            return asset('images/default-cover.png');
        }

        return asset('storage/' . $this->cover_image);
    }

    /**
     * Get formatted price string.
     */
    public function getFormattedPriceAttribute(): string
    {
        if ($this->is_free) {
            return 'Gratis';
        }

        if ($this->price === null) {
            return '';
        }

        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    /**
     * Whether an active discount exists right now.
     */
    public function getHasActiveDiscountAttribute(): bool
    {
        if ($this->is_free || !$this->discount_percent) {
            return false;
        }
        $now = now();
        if ($this->discount_start && $now->lt($this->discount_start))
            return false;
        if ($this->discount_end && $now->gt($this->discount_end))
            return false;
        return true;
    }

    /**
     * Effective price after discount (if active).
     */
    public function getEffectivePriceAttribute(): ?float
    {
        if ($this->is_free)
            return 0;
        if (!$this->price)
            return null;
        if ($this->has_active_discount && $this->discount_percent > 0) {
            return round((float) $this->price * (1 - $this->discount_percent / 100), 2);
        }
        return (float) $this->price;
    }

    /**
     * Formatted effective price string.
     */
    public function getFormattedEffectivePriceAttribute(): string
    {
        if ($this->is_free)
            return 'Gratis';
        $ep = $this->effective_price;
        if ($ep === null)
            return '';
        return 'Rp ' . number_format($ep, 0, ',', '.');
    }
}
