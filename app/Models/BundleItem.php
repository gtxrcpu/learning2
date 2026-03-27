<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BundleItem extends Model
{
    protected $table = 'bundle_items';

    protected $fillable = ['bundle_id', 'tugas_id', 'urutan'];

    public function bundle()
    {
        return $this->belongsTo(Bundle::class);
    }

    public function course()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }
}
