<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseEnrollment extends Model
{
    use HasFactory;

    protected $table = 'course_enrollments';

    protected $fillable = [
        'user_id',
        'tugas_id',
        'payment_status',
        'enrolled_at',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
    ];

    // ──────────────── Relations ────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    // ──────────────── Scopes ────────────────

    public function scopeActive($query)
    {
        return $query->whereIn('payment_status', ['free', 'paid']);
    }

    public function scopeFree($query)
    {
        return $query->where('payment_status', 'free');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    // ──────────────── Helpers ────────────────

    /**
     * Check if this enrollment gives access to the course.
     */
    public function isActive(): bool
    {
        return in_array($this->payment_status, ['free', 'paid']);
    }
}
