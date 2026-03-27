<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sesi extends Model
{
    use HasFactory;

    protected $table = 'sesi';

    protected $fillable = [
        'tugas_id',
        'nama',
        'jumlah_soal',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    public function soal()
    {
        return $this->hasMany(Soal::class)->orderBy('urutan');
    }
}
