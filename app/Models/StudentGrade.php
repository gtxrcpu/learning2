<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Events\GradeUpdated;

class StudentGrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tugas_id',
        'grade',
        'max_grade',
        'percentage',
        'graded_by',
        'graded_at',
        'feedback',
    ];

    protected $casts = [
        'grade' => 'decimal:2',
        'max_grade' => 'decimal:2',
        'percentage' => 'decimal:2',
        'graded_at' => 'datetime',
    ];

    protected $dispatchesEvents = [
        'created' => GradeUpdated::class,
        'updated' => GradeUpdated::class,
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically calculate percentage when grade is set
        static::saving(function ($grade) {
            if ($grade->grade && $grade->max_grade) {
                $grade->percentage = ($grade->grade / $grade->max_grade) * 100;
            }
        });
    }

    /**
     * Get the student who received this grade.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the assignment/tugas for this grade.
     */
    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    /**
     * Get the user who graded this.
     */
    public function gradedBy()
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    /**
     * Get formatted grade display.
     */
    public function getFormattedGradeAttribute()
    {
        return number_format((float) $this->grade, 2) . ' / ' . number_format((float) $this->max_grade, 2);
    }

    /**
     * Get letter grade based on percentage.
     */
    public function getLetterGradeAttribute()
    {
        if ($this->percentage >= 90)
            return 'A';
        if ($this->percentage >= 80)
            return 'B';
        if ($this->percentage >= 70)
            return 'C';
        if ($this->percentage >= 60)
            return 'D';
        return 'F';
    }
}
