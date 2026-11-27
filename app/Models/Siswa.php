<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'nama',
        'nis',
        'foto',
    ];

    public function progres()
    {
        return $this->hasMany(Progres::class);
    }
}