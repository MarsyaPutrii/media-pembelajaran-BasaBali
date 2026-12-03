<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Siswa - RareBali</title>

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
                url('{{ asset('images/dashboard.png') }}') center center / cover no-repeat;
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

        .navbar .user-area {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .navbar .user-info {
            text-align: right;
        }

        .navbar .user-info .name {
            font-weight: 700;
            color: #7a2c11;
            font-size: 14px;
        }

        .navbar .user-info .role {
            font-size: 12px;
            color: #b08968;
        }

        .navbar .avatar-label {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: block;
            position: relative;
        }

        .navbar .avatar-label input[type="file"] {
            display: none;
        }

        .navbar .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #d4a017, #c1440e);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 800;
            color: white;
            object-fit: cover;
            overflow: hidden;
        }

        .navbar .avatar-label::after {
            content: "✏️";
            position: absolute;
            bottom: -4px;
            right: -4px;
            font-size: 12px;
            background: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        /* ===== Menu titik tiga & dropdown ===== */
        .menu-wrap {
            position: relative;
        }

        .menu-trigger {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid #f1dcc4;
            background: white;
            color: #7a2c11;
            font-size: 18px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .menu-trigger:hover {
            background: #fff0e0;
            border-color: #d4a017;
        }

        .menu-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: white;
            border: 2px solid #f1dcc4;
            border-radius: 14px;
            box-shadow: 0 12px 25px rgba(122, 44, 17, 0.18);
            padding: 6px;
            z-index: 30;
        }

        .menu-dropdown.open {
            display: block;
        }

        .menu-dropdown button {
            width: 42px;
            height: 42px;
            border: none;
            background: none;
            border-radius: 10px;
            font-size: 20px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .menu-dropdown button:hover {
            background: #fdeae2;
        }

        /* ===== Modal konfirmasi keluar ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(122, 44, 17, 0.35);
            z-index: 50;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 20px;
            padding: 28px 30px;
            width: 320px;
            max-width: 90%;
            text-align: center;
            box-shadow: 0 20px 45px rgba(122, 44, 17, 0.25);
        }

        .modal-box .modal-icon {
            font-size: 38px;
            margin-bottom: 10px;
        }

        .modal-box h3 {
            color: #7a2c11;
            font-size: 17px;
            margin-bottom: 6px;
        }

        .modal-box p {
            color: #9a5a3a;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
        }

        .modal-actions button,
        .modal-actions a {
            flex: 1;
            padding: 11px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            font-family: 'Baloo 2', sans-serif;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            border: none;
        }

        .modal-btn-cancel {
            background: #f1dcc4;
            color: #7a2c11;
        }

        .modal-btn-confirm {
            background: linear-gradient(135deg, #d4a017, #c1440e);
            color: white;
        }

        /* ===== Content wrapper ===== */
        .content {
            max-width: 1000px;
            margin: 30px auto 0;
            padding: 0 20px;
        }

        .welcome-card {
            background: rgba(255, 253, 248, 0.95);
            border-radius: 20px;
            padding: 28px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 10px 30px rgba(193, 68, 14, 0.12);
            border: 2px solid #f1dcc4;
            margin-bottom: 30px;
        }

        .welcome-card h1 {
            color: #7a2c11;
            font-size: 24px;
            margin-bottom: 6px;
        }

        .welcome-card p {
            color: #9a5a3a;
            font-size: 14px;
        }

        .progress-wrap {
            min-width: 220px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #7a2c11;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .progress-bar {
            width: 100%;
            height: 12px;
            background: #f1dcc4;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: {{ $persenProgress }}%;
            background: linear-gradient(90deg, #d4a017, #c1440e);
            border-radius: 10px;
            transition: width 0.6s ease;
        }

        /* ===== Section title ===== */
        .section-title {
            color: #7a2c11;
            font-size: 18px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ===== Materi grid ===== */
        .materi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin-bottom: 36px;
        }

        .materi-card {
            background: rgba(255, 253, 248, 0.95);
            border: 2px solid #f1dcc4;
            border-radius: 16px;
            padding: 22px 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }

        .materi-card:hover {
            transform: translateY(-6px);
            border-color: #d4a017;
            box-shadow: 0 12px 25px rgba(193, 68, 14, 0.15);
        }

        .materi-card .emoji {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .materi-card .materi-img {
            display: block;
            width: 88px;
            height: 88px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .materi-card h3 {
            color: #7a2c11;
            font-size: 15px;
            margin-bottom: 6px;
        }

        .materi-card p {
            color: #8a6a55;
            font-size: 12.5px;
            line-height: 1.4;
        }

        .materi-card .tag {
            display: inline-block;
            margin-top: 10px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
        }

        .tag.selesai {
            color: #2e7d32;
            background: #e6f4ea;
        }

        .tag.proses {
            color: #b8860b;
            background: #fff6df;
        }

        .tag.belum {
            color: #8a6a55;
            background: #f1dcc4;
        }

        /* ===== Two column: kuis + nilai ===== */
        .two-col {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 20px;
        }

        @media (max-width: 750px) {
            .two-col {
                grid-template-columns: 1fr;
            }
        }

        .panel {
            background: rgba(255, 253, 248, 0.95);
            border: 2px solid #f1dcc4;
            border-radius: 18px;
            padding: 24px;
        }

        .quiz-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid #f1dcc4;
        }

        .quiz-item:last-child {
            border-bottom: none;
        }

        .quiz-item .info h4 {
            color: #7a2c11;
            font-size: 14px;
            margin-bottom: 3px;
        }

        .quiz-item .info span {
            font-size: 12px;
            color: #9a5a3a;
        }

        .quiz-btn {
            padding: 8px 16px;
            background: linear-gradient(135deg, #d4a017, #c1440e);
            color: white;
            font-size: 12px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .latihan-desc {
            color: #9a5a3a;
            font-size: 13.5px;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .latihan-btn {
            display: inline-block;
            padding: 11px 22px;
            font-size: 14px;
        }

        .hasil-box {
            text-align: center;
            padding: 6px 0;
        }

        .hasil-emoji { font-size: 44px; }
        .hasil-badge { color: #7a2c11; font-weight: 800; font-size: 17px; }
        .hasil-skor { color: #9a5a3a; font-size: 13.5px; margin-top: 4px; }

        .nilai-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1dcc4;
        }

        .nilai-row:last-child {
            border-bottom: none;
        }

        .nilai-row .label {
            font-size: 13px;
            color: #7a2c11;
            font-weight: 600;
        }

        .nilai-score {
            font-weight: 800;
            font-size: 15px;
            padding: 4px 12px;
            border-radius: 8px;
        }

        .nilai-score.baik {
            color: #2e7d32;
            background: #e6f4ea;
        }

        .nilai-score.cukup {
            color: #b8860b;
            background: #fff6df;
        }

        .nilai-score.kurang {
            color: #c1440e;
            background: #fdeae2;
        }

        .nilai-score.kosong {
            color: #a89383;
            background: #f1dcc4;
        }
    </style>
</head>

<body>

<div class="navbar">
    <a href="/dashboard/siswa" class="brand">Rare<span>Bali</span></a>

    <div class="user-area">
        <div class="user-info">
            <div class="name">{{ $siswa->nama }}</div>
            <div class="role">{{ ($pratinjau ?? false) ? 'Pratinjau Siswa' : 'Siswa' }}</div>
        </div>

        @if ($pratinjau ?? false)
            <div class="avatar">{{ \App\Support\GambarHelper::inisial($siswa->nama) }}</div>
        @else
        <form action="/profile/foto" method="POST" enctype="multipart/form-data" id="fotoForm">
            @csrf
            <label class="avatar-label">
                @if ($siswa->foto)
                    <img src="{{ asset('storage/' . $siswa->foto) }}" class="avatar" alt="Foto profil">
                @else
                    <div class="avatar">{{ \App\Support\GambarHelper::inisial($siswa->nama) }}</div>
                @endif
                <input type="file" name="foto" accept="image/*" onchange="document.getElementById('fotoForm').submit()">
            </label>
        </form>
        @endif

        <button class="menu-trigger" onclick="document.getElementById('logoutModal').classList.add('open')" title="Menu">⋮</button>
    </div>
</div>

<!-- Modal konfirmasi logout -->
<div class="modal-overlay" id="logoutModal">
    <div class="modal-box">
        <h3>Yakin ingin keluar?</h3>
        <p>Kamu perlu masuk lagi untuk lanjut belajar.</p>
        <div class="modal-actions">
            <button class="modal-btn-cancel" onclick="document.getElementById('logoutModal').classList.remove('open')">Batal</button>
            <a href="/logout" class="modal-btn-confirm">Ya, Keluar</a>
        </div>
    </div>
</div>

@include('partials.pratinjau-guru')

<div class="content">

    <div class="welcome-card">
        <div>
            <h1>Om Swastyastu, {{ $siswa->nama }}!</h1>
            <p>Ayo lanjutkan belajar Anggah-Ungguhing Basa Bali hari ini.</p>
        </div>

        <div class="progress-wrap">
            <div class="progress-label">
                <span>Progress Belajar</span>
                <span>{{ $persenProgress }}%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>
    </div>

    <h2 class="section-title">Materi Pembelajaran</h2>

    <div class="materi-grid">

        <a href="/pengenalan" class="materi-card">
            @php($gambar = collect(glob(public_path('images/materi/' . 'pengenalan' . '.*')))->first())
                @if ($gambar)
                    <img src="{{ asset('images/materi/' . basename($gambar)) }}" class="materi-img" alt="{{ 'Pengenalan' }}">
                @endif
            <h3>Pengenalan</h3>
            <p>Yuk kenalan dulu dengan Anggah-Ungguhing Basa Bali!</p>
            <span class="tag belum">Baca Dulu</span>
        </a>

        @foreach ($materis as $materi)
            <a href="/materi/{{ $materi->slug }}" class="materi-card">
                @php($gambar = collect(glob(public_path('images/materi/' . $materi->slug . '.*')))->first())
                @if ($gambar)
                    <img src="{{ asset('images/materi/' . basename($gambar)) }}" class="materi-img" alt="{{ $materi->nama }}">
                @endif
                <h3>{{ $materi->nama }}</h3>
                <p>{{ $materi->deskripsi }}</p>

                @if ($materi->status === 'selesai')
                    <span class="tag selesai">Selesai</span>
                @elseif ($materi->status === 'proses')
                    <span class="tag proses">Sedang Belajar</span>
                @else
                    <span class="tag belum">Belum Dimulai</span>
                @endif
            </a>
        @endforeach

    </div>

    <div class="two-col">

        <div class="panel">
            <h2 class="section-title">🧩 Latihan Soal</h2>
            <p class="latihan-desc">Jawab soal-soalnya dengan menyusun puzzle jawaban. Seru, dan boleh diulang kapan saja!</p>
            <a href="/latihan" class="quiz-btn latihan-btn">Mulai Latihan</a>
        </div>

        <div class="panel">
            <h2 class="section-title">🏆 Hasil Latihan Terakhir</h2>

            @if ($hasil)
                <div class="hasil-box">
                    <div class="hasil-emoji">{{ $hasil->emoji }}</div>
                    <div class="hasil-badge">{{ $hasil->badge }}</div>
                    <div class="hasil-skor">{{ $hasil->materi->nama ?? 'Semua Materi' }}</div>
                    <div class="hasil-skor">Benar {{ $hasil->benar }} &bull; Salah {{ $hasil->salah }}</div>
                </div>
            @else
                <p class="latihan-desc">Belum ada hasil. Yuk, mulai latihan!</p>
            @endif
        </div>

    </div>

</div>

</body>
</html>