<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilLatihan extends Model
{
    protected $fillable = [
        'siswa_id',
        'materi_id',
        'benar',
        'salah',
        'badge',
        'emoji',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Kosong = latihan semua materi
    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    // Nilai = persentase jawaban benar (0 - 100)
    public function getNilaiAttribute(): int
    {
        $total = $this->benar + $this->salah;

        return $total > 0 ? (int) round($this->benar / $total * 100) : 0;
    }

    // Badge ditentukan dari persentase jawaban benar. Ambang batas boleh diubah di sini.
    public static function badgeUntuk(int $persen): array
    {
        if ($persen >= 90) {
            return ['Jawara Basa Bali', '🥇'];
        }

        if ($persen >= 70) {
            return ['Pelajar Hebat', '🥈'];
        }

        return ['Terus Semangat', '🥉'];
    }
}