<?php

namespace App\Http\Controllers;

use App\Models\HasilLatihan;
use App\Models\Kosakata;
use App\Models\Materi;
use App\Models\Soal;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class LatihanController extends Controller
{
    // Banyak soal dalam satu kali main
    private const JUMLAH_SOAL = 10;

    // Tulisan halaman latihan sesuai bahasa yang dipilih (lang/id dan lang/ban)
    private array $teks = [];

    /**
     * Memilih bahasa latihan: 'ban' (Basa Bali, bawaan) atau 'id' (Bahasa Indonesia).
     * Bahasa dipilih lewat tombol di halaman (?bahasa=id / ?bahasa=ban) dan diingat selama sesi.
     */
    private function muatTeks(): string
    {
        $pilihan = request('bahasa');

        if (in_array($pilihan, ['id', 'ban'], true)) {
            session(['bahasa_latihan' => $pilihan]);
        }

        $bahasa = session('bahasa_latihan', 'ban');

        $dasar = require lang_path('id/latihan.php');
        $terjemahan = ($bahasa === 'ban' && file_exists(lang_path('ban/latihan.php')))
            ? require lang_path('ban/latihan.php')
            : [];

        // Tulisan yang belum diterjemahkan otomatis memakai Bahasa Indonesia
        $this->teks = array_replace($dasar, $terjemahan);

        return $bahasa;
    }

    private function t(string $kunci, array $ganti = []): string
    {
        return strtr($this->teks[$kunci] ?? $kunci, $ganti);
    }

    // /latihan = semua materi (dari dashboard), /latihan/{slug} = hanya satu materi (dari halaman materi)
    public function index($slug = null)
    {
        if (!session('siswa_id') && !session('guru_id')) {
            return redirect('/');
        }

        $materi = $slug ? Materi::where('slug', $slug)->firstOrFail() : null;

        $bahasa = $this->muatTeks();
        $soals = $this->buatSoal($materi);

        // Disimpan agar saat selesai bisa dicek jumlah soalnya cocok
        session(['latihan_total' => count($soals), 'latihan_materi' => $materi?->id]);

        return view('latihan', [
            'soals' => $soals,
            'teks' => $this->teks,
            'bahasa' => $bahasa,
            'alamat' => $materi ? '/latihan/' . $materi->slug : '/latihan',
            'kembaliKe' => $materi ? '/materi/' . $materi->slug : '/dashboard/siswa',
            'judulMateri' => $materi ? $materi->nama : ($this->teks['semua_materi'] ?? 'Semua Materi'),
        ]);
    }

    // Dipanggil otomatis saat siswa menyelesaikan semua soal
    public function selesai(Request $request)
    {
        if (!session('siswa_id') && !session('guru_id')) {
            return response()->json(['ok' => false], 401);
        }

        $request->validate([
            'benar' => 'required|integer|min:0',
            'salah' => 'required|integer|min:0',
        ]);

        $total = $request->benar + $request->salah;

        if ($total <= 0 || $total !== (int) session('latihan_total')) {
            return response()->json(['ok' => false], 422);
        }

        $persen = (int) round($request->benar / $total * 100);
        [$badge, $emoji] = HasilLatihan::badgeUntuk($persen);

        // Pratinjau guru: hasil tidak disimpan
        if (session('siswa_id')) {
            HasilLatihan::create([
                'siswa_id' => session('siswa_id'),
                'materi_id' => session('latihan_materi'),
                'benar' => $request->benar,
                'salah' => $request->salah,
                'badge' => $badge,
                'emoji' => $emoji,
        ]);
        }

        session()->forget(['latihan_total', 'latihan_materi']);

        return response()->json(['ok' => true, 'badge' => $badge, 'emoji' => $emoji]);
    }

    /**
     * Soal latihan berasal dari dua sumber yang digabung:
     *  1. Soal otomatis dari kosakata flashcard (arti / tingkatan)
     *  2. Soal pilihan ganda yang diketik guru
     * Kalau keduanya ada, maksimal setengahnya diambil dari soal guru.
     */
    private function buatSoal(?Materi $materi = null): array
    {
        $manual = $this->soalManual($materi)->shuffle();
        $otomatis = $this->soalOtomatis($materi)->shuffle();

        $jumlah = self::JUMLAH_SOAL;

        $ambilManual = min($manual->count(), $otomatis->isEmpty() ? $jumlah : intdiv($jumlah, 2));
        $ambilOtomatis = min($otomatis->count(), $jumlah - $ambilManual);
        $ambilManual = min($manual->count(), $jumlah - $ambilOtomatis); // isi kekurangan dari soal guru

        return $manual->take($ambilManual)
            ->concat($otomatis->take($ambilOtomatis))
            ->shuffle()
            ->values()
            ->all();
    }

    // Soal pilihan ganda buatan guru
    private function soalManual(?Materi $materi = null): Collection
    {
        $daftar = $materi ? Soal::where('materi_id', $materi->id)->get() : Soal::all();

        return $daftar->map(fn ($s) => [
            'id' => 'm' . $s->id,
            'pertanyaan' => $s->pertanyaan,
            'gambar' => null,
            'opsi' => array_filter(
                ['A' => $s->opsi_a, 'B' => $s->opsi_b, 'C' => $s->opsi_c, 'D' => $s->opsi_d],
                fn ($teks) => $teks !== null && $teks !== ''
            ),
            'jawaban' => $s->jawaban,
            'penjelasan' => $s->penjelasan,
        ]);
    }

    /**
     * Soal otomatis dari kosakata. Ada dua jenis:
     *  1. Arti      : Apa arti kata "Ngandika"?              -> pilih artinya
     *  2. Tingkatan : Kata "Budal" termasuk tingkatan apa?   -> pilih tingkatannya
     */
    private function soalOtomatis(?Materi $materi = null): Collection
    {
        $semua = Kosakata::with('materi')->get();

        if ($semua->count() < 4) {
            return collect();
        }

        // Hanya tingkatan yang sudah punya kosakata
        $materis = Materi::orderBy('urutan')->get()
            ->filter(fn ($m) => $semua->contains('materi_id', $m->id))
            ->values();

        $huruf = ['A', 'B', 'C', 'D'];
        $soals = collect();

        // Dari halaman materi: hanya kata materi itu. Dari dashboard: semua kata.
        $kandidat = $materi ? $semua->where('materi_id', $materi->id) : $semua;

        foreach ($kandidat as $k) {
            $istilah = $this->t(str_contains(trim($k->kata_bali), ' ') ? 'kalimat' : 'kata');
            // Soal "termasuk tingkatan apa" hanya masuk akal kalau soalnya dari semua materi
            $pakaiTingkatan = !$materi && $materis->count() >= 4 && random_int(0, 1) === 1;

            if ($pakaiTingkatan) {
                $benar = $k->materi->nama;
                $salah = $materis->pluck('nama')->reject(fn ($n) => $n === $benar)->shuffle()->take(3)->all();
                $pertanyaan = $this->t('tanya_tingkatan', [':Istilah' => ucfirst($istilah), ':kata' => $k->kata_bali]);
                $penjelasan = $this->t('jelas_tingkatan', [':kata' => $k->kata_bali, ':materi' => $benar, ':arti' => $k->arti_indonesia]);
            } else {
                $benar = $k->arti_indonesia;

                // Pengecoh diambil dari tingkatan yang sama dulu, supaya sejenis (kata dengan kata, kalimat dengan kalimat)
                $pool = $semua->where('materi_id', $k->materi_id)->pluck('arti_indonesia')
                    ->unique()->reject(fn ($a) => $a === $benar)->values();

                if ($pool->count() < 3) {
                    $pool = $semua->pluck('arti_indonesia')->unique()->reject(fn ($a) => $a === $benar)->values();
                }

                $salah = $pool->shuffle()->take(3)->all();
                $pertanyaan = $this->t('tanya_arti', [':istilah' => $istilah, ':kata' => $k->kata_bali]);
                $penjelasan = $this->t('jelas_arti', [':kata' => $k->kata_bali, ':arti' => $benar, ':materi' => $k->materi->nama]);
            }

            $opsi = collect(array_merge([$benar], $salah))->shuffle()->values();

            if ($opsi->count() < 2) {
                continue;
            }

            $opsiHuruf = [];
            $jawaban = 'A';
            foreach ($opsi as $i => $teks) {
                $opsiHuruf[$huruf[$i]] = $teks;
                if ($teks === $benar) {
                    $jawaban = $huruf[$i];
                }
            }

            $soals->push([
                'id' => 'k' . $k->id,
                'pertanyaan' => $pertanyaan,
                'gambar' => $this->gambarKata($k),
                'opsi' => $opsiHuruf,
                'jawaban' => $jawaban,
                'penjelasan' => $penjelasan,
            ]);
        }

        return $soals;
    }

    // Gambar kata (kalau ada) dari public/images/kosakata/, sama dengan yang dipakai di flashcard
    private function gambarKata(Kosakata $k): ?string
    {
        $file = collect(glob(public_path('images/kosakata/' . Str::slug($k->kata_bali) . '.*')))->first();

        return $file ? asset('images/kosakata/' . basename($file)) : null;
    }
}