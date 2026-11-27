<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $siswas = [
            ['nama' => 'I GEDE CANDRA KUSUMA', 'nis' => '946'],
            ['nama' => 'I GEDE RADI ANTARA PUTRA', 'nis' => '947'],
            ['nama' => 'I GUSTI AYU TIRTA LESTARI', 'nis' => '918'],
            ['nama' => 'I KADEK AGUS DARSANA', 'nis' => '919'],
            ['nama' => 'I KADEK DIRON PARAMA KANTA', 'nis' => '920'],
            ['nama' => 'I KADEK KUSUMA WIJAYA', 'nis' => '921'],
            ['nama' => 'I KADEK NADI ARTA', 'nis' => '922'],
            ['nama' => 'I KOMANG RANGGA TRIPRADANA', 'nis' => '923'],
            ['nama' => 'I MADE ADI SANJAYA', 'nis' => '924'],
            ['nama' => 'I MADE DWI PUTRA JAYA', 'nis' => '925'],
            ['nama' => 'I MADE MAHENDRA PUTRA', 'nis' => '926'],
            ['nama' => 'I MADE RIZKI PRADANA', 'nis' => '928'],
            ['nama' => 'I PUTU ADI GUNAWAN', 'nis' => '929'],
            ['nama' => 'I PUTU ALDI PRANATA', 'nis' => '930'],
            ['nama' => 'I PUTU OKA RAMA PUTRA', 'nis' => '931'],
            ['nama' => 'I WAYAN AGUS DARMAWAN', 'nis' => '932'],
            ['nama' => 'Ni Kadek Adila Cahyani', 'nis' => '933'],
            ['nama' => 'NI KADEK MIA ADNYANI DEWI', 'nis' => '934'],
            ['nama' => 'NI KADEK PRADA INDU WISMA PUTRI', 'nis' => '935'],
            ['nama' => 'NI KOMANG PRINITA DEWI', 'nis' => '936'],
            ['nama' => 'NI MADE ANGGITA PRATIWI', 'nis' => '937'],
            ['nama' => 'NI MADE RANI ANGRENI', 'nis' => '938'],
            ['nama' => 'NI MADE RIA SAMAYANTI', 'nis' => '939'],
            ['nama' => 'NI MADE RIA SETIAWATI', 'nis' => '927'],
            ['nama' => 'NI MADE SWASTI WAHYU NINGSIH', 'nis' => '940'],
            ['nama' => 'NI PUTU ANDIRA PUTRI', 'nis' => '941'],
            ['nama' => 'NI PUTU GITA LAKSMI DEWI', 'nis' => '942'],
            ['nama' => 'NI PUTU NITA ANJANI', 'nis' => '943'],
            ['nama' => 'NI PUTU REGINA APRILIA SWANDARI', 'nis' => '944'],
            ['nama' => 'NI PUTU YESI NATASYA PUTRI', 'nis' => '945'],
            
        ];

        foreach ($siswas as $siswa) {
            Siswa::create($siswa);
        }
    }
}