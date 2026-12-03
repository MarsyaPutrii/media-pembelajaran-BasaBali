<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $materi->nama }} - RareBali</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Baloo 2', 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(255, 243, 224, 0.82) 0%, rgba(255, 216, 184, 0.82) 100%),
                url('{{ asset('images/background materi.png') }}') center center / cover no-repeat;
            background-attachment: fixed;
            padding-bottom: 60px;
        }

        /* ===== Navbar ===== */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 253, 248, 0.95);
            padding: 16px 30px;
            box-shadow: 0 4px 15px rgba(193, 68, 14, 0.1);
        }

        .navbar .brand {
            text-decoration: none;
            font-size: 20px;
            font-weight: 800;
            color: #7a2c11;
        }

        .navbar .brand span {
            color: #d4a017;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border: 2px solid #d4a017;
            border-radius: 10px;
            background: white;
            color: #c1440e;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .back-link:hover {
            background: linear-gradient(135deg, #d4a017, #c1440e);
            color: white;
            border-color: transparent;
        }

        /* ===== Header materi ===== */
        .content {
            max-width: 1000px;
            margin: 30px auto 0;
            padding: 0 20px;
        }

        .materi-header {
            background: rgba(255, 253, 248, 0.95);
            border-radius: 20px;
            padding: 28px 32px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(193, 68, 14, 0.12);
            border: 2px solid #f1dcc4;
            margin-bottom: 30px;
        }

        .materi-header .emoji {
            font-size: 46px;
            margin-bottom: 8px;
        }

        .materi-header .header-img {
            display: block;
            width: 110px;
            height: 110px;
            object-fit: contain;
            margin: 0 auto 8px;
        }

        .materi-header h1 {
            color: #7a2c11;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .materi-header p {
            color: #9a5a3a;
            font-size: 14px;
            max-width: 500px;
            margin: 0 auto;
        }

        .penjelasan-card {
            background: rgba(255, 253, 248, 0.95);
            border-radius: 20px;
            padding: 26px 30px;
            box-shadow: 0 10px 30px rgba(193, 68, 14, 0.12);
            border: 2px solid #f1dcc4;
            margin-bottom: 30px;
        }

        .penjelasan-card h2 {
            color: #7a2c11;
            font-size: 17px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .penjelasan-card .penjelasan-img {
            height: 36px;
            width: auto;
            object-fit: contain;
        }

        .penjelasan-card p {
            text-indent: 2em; /* baris pertama tiap paragraf menjorok */
            color: #5c341f;
            font-size: 14.5px;
            line-height: 1.75;
            margin-bottom: 14px;
        }

        .penjelasan-card p:last-child {
            margin-bottom: 0;
        }

        .audio-btn {
            margin-top: 10px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid #f1dcc4;
            background: #fff0e0;
            font-size: 17px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .audio-btn { color: #c1440e; display: inline-flex; align-items: center; justify-content: center; }

        .audio-btn:hover {
            background: #ffe1a8;
            border-color: #d4a017;
            transform: scale(1.1);
        }

        .audio-btn.playing {
            background: #d4a017;
            border-color: #d4a017;
            color: white;
        }

        .bahan-card {
            background: rgba(255, 253, 248, 0.95);
            border-radius: 20px;
            padding: 26px 30px;
            box-shadow: 0 10px 30px rgba(193, 68, 14, 0.12);
            border: 2px solid #f1dcc4;
            margin-bottom: 30px;
        }

        .bahan-card h2 { color: #7a2c11; font-size: 17px; margin-bottom: 14px; }

        .bahan-item {
            display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
            padding: 12px 0; border-bottom: 1px solid #f1dcc4;
        }

        .bahan-item:last-child { border-bottom: none; padding-bottom: 0; }

        .bahan-ext {
            min-width: 52px; padding: 8px 10px; border-radius: 10px; text-align: center;
            background: #fff0e0; color: #c1440e; font-weight: 800; font-size: 12px; letter-spacing: 0.5px;
        }

        .bahan-info { flex: 1; min-width: 160px; }
        .bahan-judul { color: #7a2c11; font-weight: 700; font-size: 14.5px; }
        .bahan-ukuran { color: #b08968; font-size: 12px; }
        .bahan-aksi { display: flex; gap: 8px; }

        .bahan-btn {
            padding: 8px 16px; border-radius: 10px; border: 2px solid #d4a017; background: white;
            color: #c1440e; font-weight: 700; font-size: 13px; text-decoration: none; transition: all 0.2s ease;
        }

        .bahan-btn:hover { background: #fff0e0; }
        .bahan-btn.primary { background: linear-gradient(135deg, #d4a017, #c1440e); color: white; border-color: transparent; }

        .instruction {
            text-align: center;
            color: #7a4a30;
            font-weight: 600;
            font-size: 13.5px;
            margin-bottom: 24px;
        }

        /* ===== Flashcard grid ===== */
        .flashcard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .flashcard {
            perspective: 1000px;
            height: 230px;
            cursor: pointer;
        }

        .flashcard-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.6s;
            transform-style: preserve-3d;
        }

        .flashcard.flipped .flashcard-inner {
            transform: rotateY(180deg);
        }

        .flashcard-face {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 16px;
        }

        .flashcard-front {
            background: rgba(255, 253, 248, 0.95);
            border: 2px solid #f1dcc4;
            box-shadow: 0 10px 22px rgba(193, 68, 14, 0.12);
        }

        .flashcard-front .icon {
            font-size: 44px;
            margin-bottom: 10px;
        }

        .flashcard-front .kartu-img {
            width: 84px;
            height: 84px;
            object-fit: contain;
            margin-bottom: 8px;
        }

        .flashcard-front h3 {
            color: #7a2c11;
            font-size: 18px;
        }

        .flashcard-back .tap-hint-back {
            margin-top: 14px;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.8);
        }

        .flashcard-front .tap-hint {
            margin-top: 10px;
            font-size: 11px;
            color: #b08968;
        }

        .flashcard-back {
            background: linear-gradient(135deg, #d4a017, #c1440e);
            color: white;
            transform: rotateY(180deg);
        }

        .flashcard-back .arti {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .flashcard-back .contoh {
            font-size: 11.5px;
            line-height: 1.4;
            opacity: 0.95;
        }

        .flashcard-back .contoh-terjemahan {
            font-size: 10.5px;
            opacity: 0.8;
            margin-top: 4px;
            font-style: italic;
        }
            .latihan-cta {
            display: block; max-width: 360px; margin: 0 auto 30px; padding: 14px;
            background: linear-gradient(135deg, #d4a017, #c1440e); color: white; text-align: center;
            text-decoration: none; border-radius: 14px; font-weight: 700; font-size: 15px;
            box-shadow: 0 8px 18px rgba(193, 68, 14, 0.3); transition: all 0.25s ease;
        }

        .latihan-cta:hover { transform: translateY(-3px); }
    </style>
</head>

<body>

<div class="navbar">
    <a href="/dashboard/siswa" class="brand">Rare<span>Bali</span></a>
    <a href="/dashboard/siswa" class="back-link">Kembali</a>
</div>

@include('partials.pratinjau-guru')

<div class="content">

    <div class="materi-header">
        @php($gambarHeader = collect(glob(public_path('images/materi/' . $materi->slug . '.*')))->first())
        @if ($gambarHeader)
            <img src="{{ asset('images/materi/' . basename($gambarHeader)) }}" class="header-img" alt="{{ $materi->nama }}">
        @endif
        <h1>{{ $materi->nama }}</h1>
        <p>{{ $materi->deskripsi }}</p>
    </div>

    @if ($materi->penjelasan)
        <div class="penjelasan-card">
            @php($ikonPenjelasan = collect(glob(public_path('images/ikon-penjelasan.*')))->first())
            <h2>
                @if ($ikonPenjelasan)
                    <img src="{{ asset('images/' . basename($ikonPenjelasan)) }}" class="penjelasan-img" alt="">
                @else
                    📖
                @endif
                Yuk, kenalan dulu!
            </h2>
            @foreach (preg_split('/\n\s*\n/', trim($materi->penjelasan)) as $paragraf)
                <p>{{ $paragraf }}</p>
            @endforeach
        </div>
    @endif

    @if ($materi->bahanAjars->count() > 0)
        <div class="bahan-card">
            <h2>Bahan Ajar</h2>
            @foreach ($materi->bahanAjars as $b)
                <div class="bahan-item">
                    <div class="bahan-ext">{{ strtoupper($b->ekstensi) }}</div>
                    <div class="bahan-info">
                        <div class="bahan-judul">{{ $b->judul }}</div>
                        <div class="bahan-ukuran">{{ $b->ukuran_teks }}</div>
                    </div>
                    <div class="bahan-aksi">
                        @if ($b->ekstensi === 'pdf')
                            <a href="/bahan/{{ $b->id }}" target="_blank" class="bahan-btn">Buka</a>
                        @endif
                        <a href="/bahan/{{ $b->id }}?unduh=1" class="bahan-btn primary">Unduh</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($materi->kosakatas->count() > 0)
    <p class="instruction">👉 Ketuk kartu untuk melihat artinya!</p>

    <div class="flashcard-grid">
        @foreach ($materi->kosakatas as $kosakata)
            <div class="flashcard" onclick="kartuDiketuk(this)">
                <div class="flashcard-inner">
                    <div class="flashcard-face flashcard-front">
                        @php($gambarKata = collect(glob(public_path('images/kosakata/' . \Illuminate\Support\Str::slug($kosakata->kata_bali) . '.*')))->first())
                        @if ($gambarKata)
                            <img src="{{ asset('images/kosakata/' . basename($gambarKata)) }}" class="kartu-img" alt="{{ $kosakata->kata_bali }}">
                        @else
                            <div class="icon">{{ $kosakata->icon }}</div>
                        @endif
                        <h3 style="font-size: {{ mb_strlen($kosakata->kata_bali) > 20 ? '14px' : '18px' }};">{{ $kosakata->kata_bali }}</h3>
                        @php($audioUrl = \App\Support\GambarHelper::urlAudio(\Illuminate\Support\Str::slug($kosakata->kata_bali)) ?? ($kosakata->audio ? asset($kosakata->audio) : null))
                        @if ($audioUrl)
                            <button type="button" class="audio-btn" title="Dengarkan pelafalan"
                                onclick="playAudio(event, this, '{{ $audioUrl }}')">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
                            </button>
                        @endif
                        <div class="tap-hint">Ketuk untuk lihat arti</div>
                    </div>
                    <div class="flashcard-face flashcard-back">
                        <div class="arti">{{ $kosakata->arti_indonesia }}</div>
                        @if ($kosakata->contoh_kalimat)
                            <div class="contoh">"{{ $kosakata->contoh_kalimat }}"</div>
                            <div class="contoh-terjemahan">{{ $kosakata->contoh_terjemahan }}</div>
                        @endif
                        <div class="tap-hint-back">Ketuk untuk kembali</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    @if ($materi->kosakatas->count() > 0 || $materi->soals->count() > 0)
        <a href="/latihan/{{ $materi->slug }}" class="latihan-cta">🧩 Latihan Soal</a>
    @endif

</div>

<script>
    let currentAudio = null;
    let currentBtn = null;

    // Progres otomatis: materi dianggap selesai saat semua kartu sudah dibuka
    const TOTAL_KARTU = {{ $materi->kosakatas->count() }};
    const SLUG_MATERI = @json($materi->slug);
    const kartuDilihat = new Set();
    let selesaiTerkirim = false;

    function kartuDiketuk(kartu) {
        kartu.classList.toggle('flipped');
        kartuDilihat.add(kartu);

        if (!selesaiTerkirim && TOTAL_KARTU > 0 && kartuDilihat.size >= TOTAL_KARTU) {
            selesaiTerkirim = true;

            fetch('/materi/' + SLUG_MATERI + '/selesai', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).catch(() => { selesaiTerkirim = false; });
        }
    }

    function playAudio(event, btn, url) {
        // Supaya kartu tidak ikut terbalik saat tombol audio diketuk
        event.stopPropagation();

        // Hentikan audio sebelumnya kalau masih berbunyi
        if (currentAudio) {
            currentAudio.pause();
            currentAudio.currentTime = 0;
            if (currentBtn) currentBtn.classList.remove('playing');
        }

        currentAudio = new Audio(url);
        currentBtn = btn;
        btn.classList.add('playing');

        currentAudio.play().catch(() => btn.classList.remove('playing'));
        currentAudio.onended = function () {
            btn.classList.remove('playing');
        };
    }
</script>

</body>
</html>