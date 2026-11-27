<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kosakata extends Model
{
    protected $fillable = [
        'materi_id',
        'kata_bali',
        'arti_indonesia',
        'contoh_kalimat',
        'contoh_terjemahan',
        'icon',
        'audio',
        'urutan',
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
}