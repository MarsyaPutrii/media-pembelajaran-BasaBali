<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $gurus = [
            ['nama' => 'Ni Luh Erna Lestari', 'password' => '123456'],
            // ... tambahkan guru lain sesuai kebutuhan
            // format: ['nama' => 'Nama Lengkap', 'password' => 'kode angka'],
        ];

        foreach ($gurus as $guru) {
            Guru::create([
                'nama' => $guru['nama'],
                'password' => Hash::make($guru['password']), // password disimpan dalam bentuk hash
            ]);
        }
    }
}