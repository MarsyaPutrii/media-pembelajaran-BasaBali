<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanAjar extends Model
{
    protected $table = 'bahan_ajars';

    protected $fillable = [
        'materi_id',
        'judul',
        'path',
        'nama_asli',
        'ekstensi',
        'ukuran',
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    // Contoh: "245 KB" atau "3,2 MB"
    public function getUkuranTeksAttribute(): string
    {
        $kb = $this->ukuran / 1024;

        return $kb >= 1024
            ? number_format($kb / 1024, 1, ',', '.') . ' MB'
            : max(1, (int) round($kb)) . ' KB';
    }
}