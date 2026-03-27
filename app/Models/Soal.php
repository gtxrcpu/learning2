<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    use HasFactory;

    protected $table = 'soal';

    protected $fillable = [
        'sesi_id',
        'tipe',
        'konten',
        'poin',
        'urutan',
        'image_path',
        'kunci_essay',
        'pembahasan',
    ];

    public function sesi()
    {
        return $this->belongsTo(Sesi::class);
    }

    public function jawaban()
    {
        return $this->hasMany(Jawaban::class);
    }

    public function pengumpulan()
    {
        return $this->hasMany(Pengumpulan::class);
    }

    public function jawabanBenar()
    {
        return $this->hasOne(Jawaban::class)->where('is_correct', true);
    }

    /**
     * Get the full URL for the question image
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image_path) {
            return null;
        }

        return asset('storage/' . $this->image_path);
    }
}
