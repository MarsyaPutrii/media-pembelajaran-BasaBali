<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = [
        'slug',
        'nama',
        'deskripsi',
        'penjelasan',
        'emoji',
        'urutan',
    ];

    public function progres()
    {
        return $this->hasMany(Progres::class);
    }

    public function kosakatas()
    {
        return $this->hasMany(Kosakata::class)->orderBy('urutan');
    }

    public function bahanAjars()
    {
        return $this->hasMany(BahanAjar::class)->orderBy('id');
    }

    public function soals()
    {
        return $this->hasMany(Soal::class);
    }
}