<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = [
        'nama',
        'password',
        'foto',
    ];

    protected $hidden = [
        'password',
    ];
}