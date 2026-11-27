<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use App\Models\Kosakata;
use App\Models\Materi;
use App\Models\Soal;
use App\Support\GambarHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Soal latihan siswa berasal dari dua sumber:
 *  - kata (kosakata) -> dijadikan soal otomatis
 *  - soal pilihan ganda yang diketik guru
 */
class GuruSoalController extends Controller implements HasMiddleware
{
    // Hanya guru yang sudah login yang boleh membuka halaman ini
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if (!session('guru_id')) {
                    return redirect('/');
                }

                return $next($request);
            },
        ];
    }

    public function index()
    {
        return view('guru-soal', [
            'materis' => Materi::with('kosakatas')->orderBy('urutan')->get(),
            'soals' => Soal::with('materi')->orderBy('urutan')->get(),
            'totalKata' => Kosakata::count(),
            'totalSoal' => Kosakata::count() + Soal::count(),
        ]);
    }

    // ----- Soal pilihan ganda buatan guru -----

    public function storeSoal(Request $request)
    {
        $data = $request->validate([
            'materi_id' => 'nullable|exists:materis,id',
            'pertanyaan' => 'required|string|max:1000',
            'opsi_a' => 'required|string|max:255',
            'opsi_b' => 'required|string|max:255',
            'opsi_c' => 'required|string|max:255',
            'opsi_d' => 'required|string|max:255',
            'jawaban' => 'required|in:A,B,C,D',
            'penjelasan' => 'nullable|string|max:1000',
        ]);

        Soal::create([
            'materi_id' => $data['materi_id'] ?? null,
            'urutan' => ((int) Soal::max('urutan')) + 1,
            'pertanyaan' => $data['pertanyaan'],
            'opsi_a' => $data['opsi_a'],
            'opsi_b' => $data['opsi_b'],
            'opsi_c' => $data['opsi_c'],
            'opsi_d' => $data['opsi_d'],
            'jawaban' => $data['jawaban'],
            'penjelasan' => $data['penjelasan'] ?? null,
        ]);

        return redirect('/guru/soal')->with('status', 'Soal pilihan ganda berhasil ditambahkan.');
    }

    public function destroySoal(Soal $soal)
    {
        $soal->delete();

        return redirect('/guru/soal')->with('status', 'Soal berhasil dihapus.');
    }

    // ----- Kata untuk soal otomatis (juga tampil sebagai flashcard) -----

    public function store(Request $request)
    {
        $data = $request->validate([
            'materi_id' => 'required|exists:materis,id',
            'kata_bali' => 'required|string|max:255',
            'arti_indonesia' => 'required|string|max:255',
            'contoh_kalimat' => 'nullable|string|max:500',
            'contoh_terjemahan' => 'nullable|string|max:500',
            'gambar' => 'nullable|image|max:2048',
            'audio' => 'nullable|file|extensions:mp3,m4a,mp4,aac,ogg,oga,opus,wav,webm|max:5120',
        ]);

        Kosakata::create([
            'materi_id' => $data['materi_id'],
            'kata_bali' => $data['kata_bali'],
            'arti_indonesia' => $data['arti_indonesia'],
            'contoh_kalimat' => $data['contoh_kalimat'] ?? null,
            'contoh_terjemahan' => $data['contoh_terjemahan'] ?? null,
            'urutan' => ((int) Kosakata::where('materi_id', $data['materi_id'])->max('urutan')) + 1,
        ]);

        if ($request->hasFile('gambar')) {
            GambarHelper::simpan($request->file('gambar'), 'kosakata', Str::slug($data['kata_bali']));
        }

        if ($request->hasFile('audio')) {
            GambarHelper::simpanAudio($request->file('audio'), Str::slug($data['kata_bali']));
        }

        return redirect('/guru/soal')->with('status', 'Kata "' . $data['kata_bali'] . '" berhasil ditambahkan.');
    }

    public function destroy(Kosakata $kosakata)
    {
        $kata = $kosakata->kata_bali;
        $slug = Str::slug($kata);

        $kosakata->delete();
        GambarHelper::bersihkanKosakata([$slug]);

        return redirect('/guru/soal')->with('status', 'Kata "' . $kata . '" berhasil dihapus.');
    }
}