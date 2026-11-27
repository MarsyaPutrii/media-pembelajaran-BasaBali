<?php

namespace App\Support;

use App\Models\Kosakata;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Mengelola gambar yang disimpan di public/images/{folder}/{nama}.{ekstensi}
 * (materi, kosakata, dan ikon dashboard guru).
 */
class GambarHelper
{
    public static function url(string $folder, string $nama): ?string
    {
        if ($nama === '') {
            return null;
        }

        $file = collect(glob(public_path("images/$folder/$nama.*")))->first();

        return $file ? asset("images/$folder/" . basename($file)) : null;
    }

    // ----- Audio pelafalan: public/audio/{kata}.{mp3|m4a|mp4|...} -----

    public static function urlAudio(string $nama): ?string
    {
        if ($nama === '') {
            return null;
        }

        $file = collect(glob(public_path("audio/$nama.*")))->first();

        return $file ? asset('audio/' . basename($file)) : null;
    }

    public static function simpanAudio(UploadedFile $file, string $nama): void
    {
        if ($nama === '') {
            return;
        }

        File::ensureDirectoryExists(public_path('audio'));
        self::hapusAudio($nama);

        // Ekstensi sudah dibatasi daftar yang diizinkan saat validasi
        $file->move(public_path('audio'), "$nama." . strtolower($file->getClientOriginalExtension()));
    }

    public static function hapusAudio(string $nama): void
    {
        if ($nama === '') {
            return;
        }

        foreach (glob(public_path("audio/$nama.*")) ?: [] as $file) {
            File::delete($file);
        }
    }

    public static function simpan(UploadedFile $file, string $folder, string $nama): void
    {
        if ($nama === '') {
            return;
        }

        File::ensureDirectoryExists(public_path("images/$folder"));
        self::hapus($folder, $nama); // buang gambar lama agar tidak bentrok ekstensi

        // Ekstensi diambil dari isi file (bukan nama file dari pengguna) demi keamanan
        $ekstensi = $file->guessExtension() ?: 'png';
        if ($ekstensi === 'jpeg') {
            $ekstensi = 'jpg';
        }

        $file->move(public_path("images/$folder"), "$nama.$ekstensi");
    }

    public static function hapus(string $folder, string $nama): void
    {
        if ($nama === '') {
            return;
        }

        foreach (glob(public_path("images/$folder/$nama.*")) ?: [] as $file) {
            File::delete($file);
        }
    }

    // Hapus gambar kata yang sudah tidak dipakai kosakata mana pun
    public static function bersihkanKosakata(array $slugs): void
    {
        $dipakai = Kosakata::pluck('kata_bali')->map(fn ($k) => Str::slug($k))->all();

        foreach ($slugs as $slug) {
            if (!in_array($slug, $dipakai, true)) {
                self::hapus('kosakata', $slug);
                self::hapusAudio($slug);
            }
        }
    }
}