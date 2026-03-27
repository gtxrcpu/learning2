<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TryoutSiswa extends Model
{
    use HasFactory;

    protected $table = 'tryout_siswa';

    protected $fillable = [
        'tugas_id',
        'user_id',
        'waktu_mulai',
        'waktu_selesai',
        'sisa_waktu',
        'total_nilai',
        'status',
        'session_token',
        'last_activity',
        'state',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'sisa_waktu' => 'integer',
        'total_nilai' => 'float',
        'last_activity' => 'datetime',
        'state' => 'array',
    ];

    // Relations
    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pengumpulan()
    {
        return $this->hasMany(Pengumpulan::class);
    }

    // Scopes
    public function scopeSedangMengerjakan($query)
    {
        return $query->where('status', 'sedang_mengerjakan');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    // Accessors
    public function getProgressAttribute()
    {
        $totalSoal = null;
        if ($this->relationLoaded('tugas') && $this->tugas) {
            if (isset($this->tugas->sesi_sum_jumlah_soal)) {
                $totalSoal = (int) $this->tugas->sesi_sum_jumlah_soal;
            } elseif ($this->tugas->relationLoaded('sesi')) {
                $totalSoal = $this->tugas->sesi->sum('jumlah_soal');
            }
        }
        if ($totalSoal === null) {
            $totalSoal = $this->tugas->sesi->sum('jumlah_soal');
        }

        $soalDijawab = null;
        if (array_key_exists('pengumpulan_count', $this->attributes)) {
            $soalDijawab = (int) $this->attributes['pengumpulan_count'];
        } elseif ($this->relationLoaded('pengumpulan')) {
            $soalDijawab = $this->pengumpulan->count();
        }
        if ($soalDijawab === null) {
            $soalDijawab = $this->pengumpulan()->count();
        }

        return $totalSoal > 0 ? ($soalDijawab / $totalSoal) * 100 : 0;
    }

    public function getJawabanBenarAttribute()
    {
        return $this->pengumpulan()
            ->whereHas('jawaban', function ($q) {
                $q->where('is_correct', true);
            })
            ->count();
    }

    public function getJawabanSalahAttribute()
    {
        return $this->pengumpulan()
            ->whereHas('jawaban', function ($q) {
                $q->where('is_correct', false);
            })
            ->count();
    }
}
