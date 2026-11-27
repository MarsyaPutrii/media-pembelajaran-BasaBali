<?php

namespace Database\Seeders;

use App\Models\Materi;
use Illuminate\Database\Seeder;

class PenjelasanMateriSeeder extends Seeder
{
    public function run(): void
    {
        // Materi baru: Basa Alus Mider (dibuat kalau belum ada), diurutkan setelah Alus Sor
        Materi::updateOrCreate(
            ['slug' => 'alus-mider'],
            [
                'nama' => 'Basa Alus Mider',
                'deskripsi' => 'Kata-kata halus yang bisa dipakai kepada siapa saja.',
                'emoji' => '🤝',
                'urutan' => 3,
            ]
        );
        Materi::where('slug', 'madya')->update(['urutan' => 4]);
        Materi::where('slug', 'kasar')->update(['urutan' => 5]);

        // Paragraf dipisah dengan baris kosong
        $penjelasan = [
            'alus-singgih' => "Basa Singgih inggih punika basa sané kanggén nyungjungang (menghormati) ri kala matur ring Tri Wangsa, Sang ngamong jagat (mapangkat) taler Atiti (tamu). Basa singgih kapah dados patpat: basa alus singgih (ASI), basa alus sor (ASO), basa alus madia (AMA) miwah basa alus mider (AMI).\n\nBasa alus singgih manggé ri kala matur ring wangsa sané tegehan utawi singgihang (dihormati). Upama: seda (mati), mantuk (pulang), ngandika (berbicara), ngaksi (melihat), mireng (mendengar), Ida (beliau), wikan (pandai), parab (nama), titiang (saya), marayunan (makan), msl.\n\nContoh: Ida Pedanda marayunan ring pawaregan.",

            'alus-sor' => "Basa alus Sor anggen ngandapang raga ri kala matur ring wangsa tegehan.\n\ncontoh: Ipun mawasta I Madé Putra. ",

            'alus-mider' => "Basa alus mider, dados kanggén midehan ring wangsa tegehan utawi wangsa endépan.\n\ncontoh: Ida sampu rauh saking Jawi, ipun taler sampun rauh.",

            'alus-madya' => "Basa alus madia, rasa basané tengah-tengah, dados anggé ngraos sareng sané tegehan utawi endepan (beténan).\n\ncontoh: Dayu ampun sirep ring pakoleman",

            'kasar' => "Basa kasamén/ kapara/ basa andap basa sané sampun lumbrah kanggén masawitra serahina.",
        ];

        foreach ($penjelasan as $slug => $teks) {
            Materi::where('slug', $slug)->update(['penjelasan' => $teks]);
        }
    }
}