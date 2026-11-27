<?php

namespace App\Http\Controllers;

use App\Models\BahanAjar;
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

        if ($bahan->ekstensi === 'pdf' && !$request->boolean('unduh')) {
            return response()->file($disk->path($bahan->path), ['Content-Type' => 'application/pdf']);
        }

        return $disk->download($bahan->path, $bahan->nama_asli);
    }
}