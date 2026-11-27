<?php

namespace Database\Seeders;

use App\Models\Materi;
use Illuminate\Database\Seeder;

class UbahNamaMateriSeeder extends Seeder
{
    public function run(): void
    {
        // Kunci array = slug (JANGAN diubah). Yang boleh diubah: nama, emoji, deskripsi.
        $perubahan = [
            'alus-singgih' => [
                'nama' => 'Basa Alus Singgih',
                'emoji' => '🙏',
                'deskripsi' => 'Kata-kata halus untuk menghormati lawan bicara.',
            ],
            'alus-sor' => [
                'nama' => 'Basa Alus Sor',
                'emoji' => '🌾',
                'deskripsi' => 'Kata-kata halus untuk merendahkan diri sendiri.',
            ],
            'alus-mider' => [
                'nama' => 'Basa Alus Mider',
                'emoji' => '🤝',
                'deskripsi' => 'Kata-kata halus yang bisa dipakai kepada siapa saja.',
            ],
            'madya' => [
                'nama' => 'Basa Alus Madia',
                'emoji' => '🌤️',
                'deskripsi' => 'Kata-kata halus dengan rasa bahasa tengah-tengah.',
            ],
            'kasar' => [
                'nama' => 'Basa Kasar / Andap',
                'emoji' => '💬',
                'deskripsi' => 'Bahasa santai untuk percakapan sesama teman sebaya.',
            ],
        ];

        foreach ($perubahan as $slug => $data) {
            Materi::where('slug', $slug)->update($data);
        }
    }
}