<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $fillable = [
        'materi_id',
        'urutan',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'jawaban',
        'penjelasan',
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
}