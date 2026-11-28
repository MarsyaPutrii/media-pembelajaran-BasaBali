<?php

namespace App\Http\Controllers;

use App\Models\BahanAjar;
use App\Models\Progres;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BahanController extends Controller
{
    // PDF dibuka langsung di browser; jenis lain (PPT, Word, dst.) diunduh
    public function tampil(Request $request, BahanAjar $bahan)
    {
        if (!session('siswa_id') && !session('guru_id')) {
            return redirect('/');
        }

        $disk = Storage::disk('public');

        if (!$disk->exists($bahan->path)) {
            abort(404);
        }

        // Materi yang tidak punya flashcard dianggap selesai saat siswa membuka/mengunduh filenya
        if (session('siswa_id') && $bahan->materi && $bahan->materi->kosakatas()->doesntExist()) {
            Progres::updateOrCreate(
                ['siswa_id' => session('siswa_id'), 'materi_id' => $bahan->materi_id],
                ['status' => 'selesai']
            );
        }

        if ($bahan->ekstensi === 'pdf' && !$request->boolean('unduh')) {
            return response()->file($disk->path($bahan->path), ['Content-Type' => 'application/pdf']);
        }

        return $disk->download($bahan->path, $bahan->nama_asli);
    }
}