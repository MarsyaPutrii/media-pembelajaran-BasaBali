<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengenalan Anggah-Ungguhing - RareBali</title>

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

        .content {
            max-width: 750px;
            margin: 30px auto 0;
            padding: 0 20px;
        }

        .header-card {
            background: rgba(255, 253, 248, 0.95);
            border-radius: 20px;
            padding: 28px 32px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(193, 68, 14, 0.12);
            border: 2px solid #f1dcc4;
            margin-bottom: 24px;
        }

        .header-card .emoji {
            font-size: 44px;
            margin-bottom: 8px;
        }

        .header-card .header-img {
            display: block;
            width: 110px;
            height: 110px;
            object-fit: contain;
            margin: 0 auto 8px;
        }

        .header-card h1 {
            color: #7a2c11;
            font-size: 22px;
        }

        .reading-card {
            background: rgba(255, 253, 248, 0.95);
            border-radius: 20px;
            padding: 30px 32px;
            box-shadow: 0 10px 30px rgba(193, 68, 14, 0.12);
            border: 2px solid #f1dcc4;
            margin-bottom: 24px;
        }

        .reading-card h2 {
            color: #7a2c11;
            font-size: 17px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .reading-card p {
            text-indent: 2em; /* baris pertama tiap paragraf menjorok */
            color: #5c341f;
            font-size: 14.5px;
            line-height: 1.75;
            margin-bottom: 16px;
        }

        .reading-card p:last-child {
            margin-bottom: 0;
        }

        .highlight-box {
            background: #fff0e0;
            border-left: 4px solid #d4a017;
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 24px;
        }

        .highlight-box p {
            color: #7a2c11;
            font-size: 14px;
            font-weight: 600;
            margin: 0;
            line-height: 1.6;
        }

        .tingkatan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }

        .tingkatan-item {
            display: block;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.25s ease;
            background: #fff9f2;
            border: 2px solid #f1dcc4;
            border-radius: 14px;
            padding: 14px 12px;
            text-align: center;
        }

        .tingkatan-item:hover {
            transform: translateY(-5px);
            border-color: #d4a017;
            box-shadow: 0 10px 22px rgba(193, 68, 14, 0.15);
        }

        .tingkatan-item .tingkatan-img {
            display: block;
            width: 64px;
            height: 64px;
            object-fit: contain;
            margin: 0 auto 8px;
        }

        .tingkatan-item .icon {
            font-size: 26px;
            margin-bottom: 6px;
        }

        .tingkatan-item .nama {
            font-weight: 700;
            color: #7a2c11;
            font-size: 13.5px;
        }

        .continue-btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #d4a017, #c1440e);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 8px 18px rgba(193, 68, 14, 0.3);
            transition: all 0.25s ease;
        }

        .continue-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(193, 68, 14, 0.4);
        }
    </style>
</head>

<body>

<div class="navbar">
    <a href="/dashboard/siswa" class="brand">Rare<span>Bali</span></a>
    <a href="/dashboard/siswa" class="back-link">Kembali</a>
</div>

@include('partials.pratinjau-guru')

<div class="content">

    <div class="header-card">
        @php($gambarHeader = collect(glob(public_path('images/materi/pengenalan.*')))->first())
        @if ($gambarHeader)
            <img src="{{ asset('images/materi/' . basename($gambarHeader)) }}" class="header-img" alt="Pengenalan">
        @endif
        <h1>Pengenalan Anggah-Ungguhing Basa Bali</h1>
    </div>

    <div class="reading-card">
        <h2>🌺 Apa itu Anggah-Ungguhing Basa Bali?</h2>

        <p>
            Anggah-ungguhing basa Bali adalah sistem tingkatan bahasa yang merupakan salah satu keunikan Bahasa Bali.
            Bahasa Bali dikenal rumit dan unik karena sistem bicaranya tergantung dari adanya kosakata yang memiliki
            bentuk kasar-halus yang disebut sor-singgih atau anggah-ungguh basa. Berdasarkan anggah-ungguh kruna
            sebagai pembentuknya, tingkatan bicara bahasa Bali dibedakan atas basa kasar, basa andap, basa madia, dan
            basa alus yang meliputi alus singgih, alus sor, dan alus mider (Suwija, 2019).
        </p>

        <p>
            Basa Bali sané manggé mangkin sampun marupa basa campuhan (gabungan), inggih punika wed Bali kacampuhin
            antuk basa dura negara minakadi: basa Jawa, Sansekerta, Arab, Portugis, Tionghoa, Parsi, Tamil, Wlanda,
            Inggris, miwah sané lianan.
        </p>

        <p>
            Basa Bali punika madué undag-undagan sané mawasta Sor Singgih Basa. Nganutin buku lapuran olih Tim
            Penéliti Fakultas Sastra Universitas Udayana Denpasar taun 1978/1979, istilah Sor Singgih Basa punika
            taler kawastanin unda-usuk basa. Kawéntenan undag-undagan basa punika ring Bali sampun keni pengaruh
            saking Jawi utawi Hindu, majalaran saking kasta sané mawasta Catur Wangsa, inggih punika: Brahmana,
            Satria, Wesia, miwah Sudra (jaba) (Tinggen, 1998: 1).
        </p>
    </div>

    <div class="highlight-box">
        <p>💡 Sor singgih basa kapah dados kalih: Basa Singgih (dipakai untuk menghormati) dan Basa Sor.</p>
    </div>

    <div class="reading-card">
        <h2>📚 Tingkatan yang akan kamu pelajari</h2>

        <div class="tingkatan-grid">
            @foreach ($materis as $materi)
                <a href="/materi/{{ $materi->slug }}" class="tingkatan-item">
                    @php($gambar = collect(glob(public_path('images/materi/' . $materi->slug . '.*')))->first())
                    @if ($gambar)
                        <img src="{{ asset('images/materi/' . basename($gambar)) }}" class="tingkatan-img" alt="{{ $materi->nama }}">
                    @endif
                    <div class="nama">{{ preg_replace('/^Basa\s+/', '', $materi->nama) }}</div>
                </a>
            @endforeach
        </div>
    </div>

    <a href="/dashboard/siswa" class="continue-btn">Yuk, mulai belajar! 🌸</a>

</div>

</body>
</html>