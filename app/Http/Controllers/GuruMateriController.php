<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Routing\Controllers\HasMiddleware;
use App\Models\BahanAjar;
use App\Models\Materi;
use App\Support\GambarHelper;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GuruMateriController extends Controller implements HasMiddleware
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

    // Jenis file bahan ajar yang boleh diunggah
    private const EKSTENSI = 'pdf,ppt,pptx,doc,docx,xls,xlsx,odp,odt,ods';

    public function index()
    {
        return view('guru-materi', ['materis' => $this->daftar(), 'edit' => null]);
    }

    public function edit(Materi $materi)
    {
        $materi->load('bahanAjars');

        return view('guru-materi', ['materis' => $this->daftar(), 'edit' => $materi]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $slug = $this->slugUnik($data['nama']);

        $materi = Materi::create([
            'slug' => $slug,
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'penjelasan' => $data['penjelasan'] ?? null,
            'urutan' => ((int) Materi::max('urutan')) + 1,
        ]);

        if ($request->hasFile('gambar')) {
            GambarHelper::simpan($request->file('gambar'), 'materi', $slug);
        }

        if ($request->hasFile('bahan')) {
            $this->simpanBahan($materi, $request->file('bahan'), $request->input('judul_bahan'));
        }

        return redirect('/guru/materi')->with('status', 'Materi "' . $data['nama'] . '" berhasil ditambahkan.');
    }

    public function update(Request $request, Materi $materi)
    {
        $data = $this->validasi($request);

        // Slug sengaja tidak diubah supaya alamat halaman dan nama file gambar tetap sama
        $materi->update([
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'penjelasan' => $data['penjelasan'] ?? null,
        ]);

        if ($request->hasFile('gambar')) {
            GambarHelper::simpan($request->file('gambar'), 'materi', $materi->slug);
        }

        if ($request->hasFile('bahan')) {
            $this->simpanBahan($materi, $request->file('bahan'), $request->input('judul_bahan'));
        }

        return redirect('/guru/materi')->with('status', 'Materi "' . $data['nama'] . '" berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        $nama = $materi->nama;
        $slugKata = $materi->kosakatas->map(fn ($k) => Str::slug($k->kata_bali))->unique()->all();

        foreach ($materi->bahanAjars as $bahan) {
            Storage::disk('public')->delete($bahan->path);
        }

        GambarHelper::hapus('materi', $materi->slug);
        $materi->delete(); // kata, soal, bahan ajar, dan progres materi ini ikut terhapus (cascade)
        GambarHelper::bersihkanKosakata($slugKata);

        return redirect('/guru/materi')->with('status', 'Materi "' . $nama . '" berhasil dihapus.');
    }

    // Menambah file bahan ajar ke materi yang sudah ada
    public function tambahBahan(Request $request, Materi $materi)
    {
        $request->validate([
            'bahan' => 'required|file|extensions:' . self::EKSTENSI . '|max:30720',
            'judul_bahan' => 'nullable|string|max:150',
        ]);

        $this->simpanBahan($materi, $request->file('bahan'), $request->input('judul_bahan'));

        return redirect('/guru/materi/' . $materi->id . '/edit')->with('status', 'Bahan ajar berhasil ditambahkan.');
    }

    public function hapusBahan(BahanAjar $bahan)
    {
        $materiId = $bahan->materi_id;

        Storage::disk('public')->delete($bahan->path);
        $bahan->delete();

        return redirect('/guru/materi/' . $materiId . '/edit')->with('status', 'Bahan ajar berhasil dihapus.');
    }

    private function simpanBahan(Materi $materi, UploadedFile $file, ?string $judul): void
    {
        $ekstensi = strtolower($file->getClientOriginalExtension());
        $namaAsli = $file->getClientOriginalName();
        $ukuran = $file->getSize();

        // Nama file di server diacak; ekstensi hanya dari daftar yang diizinkan
        $path = $file->storeAs('bahan-ajar', Str::random(40) . '.' . $ekstensi, 'public');

        $materi->bahanAjars()->create([
            'judul' => $judul ?: pathinfo($namaAsli, PATHINFO_FILENAME),
            'path' => $path,
            'nama_asli' => $namaAsli,
            'ekstensi' => $ekstensi,
            'ukuran' => $ukuran,
        ]);
    }

    private function daftar()
    {
        return Materi::withCount(['kosakatas', 'bahanAjars'])->orderBy('urutan')->get();
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
            'penjelasan' => 'nullable|string|max:5000',
            'gambar' => 'nullable|image|max:2048',
            'bahan' => 'nullable|file|extensions:' . self::EKSTENSI . '|max:30720',
            'judul_bahan' => 'nullable|string|max:150',
        ]);
    }

    private function slugUnik(string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'materi';
        $slug = $dasar;
        $i = 2;

        // 'pengenalan' dipakai halaman Pengenalan, jadi tidak boleh dipakai materi
        while ($slug === 'pengenalan' || Materi::where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}