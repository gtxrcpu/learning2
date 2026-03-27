<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jawaban extends Model
{
    use HasFactory;

    protected $table = 'jawaban';

    protected $fillable = [
        'soal_id',
        'konten',
        'is_correct',
        'pembahasan',
        'image_path',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function soal()
    {
        return $this->belongsTo(Soal::class);
    }

    /**
     * Get the full URL for the answer image
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image_path) {
            return null;
        }

        return asset('storage/' . $this->image_path);
    }
}
