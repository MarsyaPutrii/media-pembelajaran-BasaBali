<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Guru') - RareBali</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Baloo 2', 'Segoe UI', Arial, sans-serif; }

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
            position: sticky; top: 0; z-index: 40;
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(255, 253, 248, 0.95); padding: 16px 30px;
            box-shadow: 0 4px 15px rgba(193, 68, 14, 0.1);
        }
        .navbar .brand { text-decoration: none; font-size: 20px; font-weight: 800; color: #7a2c11; }
        .navbar .brand span { color: #d4a017; }
        .navbar .user-area { display: flex; align-items: center; gap: 14px; }
        .navbar .user-info { text-align: right; }
        .navbar .user-info .name { font-weight: 700; color: #7a2c11; font-size: 14px; }
        .navbar .user-info .role { font-size: 12px; color: #b08968; }

        .avatar-label { width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: block; position: relative; }
        .avatar-label input[type="file"] { display: none; }
        .avatar {
            width: 40px; height: 40px; border-radius: 50%; object-fit: cover; overflow: hidden;
            background: linear-gradient(135deg, #d4a017, #c1440e); color: white; font-weight: 800; font-size: 17px;
            display: flex; align-items: center; justify-content: center;
        }
        .avatar-label::after {
            content: "✎"; position: absolute; bottom: -4px; right: -4px; width: 18px; height: 18px; border-radius: 50%;
            background: white; color: #c1440e; font-size: 11px; font-weight: 800;
            display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .menu-trigger {
            width: 36px; height: 36px; border-radius: 50%; border: 2px solid #f1dcc4; background: white; color: #7a2c11;
            font-size: 18px; font-weight: 800; cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: all 0.2s ease;
        }
        .menu-trigger:hover { background: #fff0e0; border-color: #d4a017; }

        /* ===== Jendela konfirmasi (keluar & hapus) ===== */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(122, 44, 17, 0.35); z-index: 50; align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: white; border-radius: 20px; padding: 28px 30px; width: 340px; max-width: 90%;
            text-align: center; box-shadow: 0 20px 45px rgba(122, 44, 17, 0.25);
        }
        .modal-box h3 { color: #7a2c11; font-size: 17px; margin-bottom: 6px; }
        .modal-box p { color: #9a5a3a; font-size: 13px; margin-bottom: 20px; line-height: 1.5; }
        .modal-actions { display: flex; gap: 10px; }
        .modal-actions button, .modal-actions a {
            flex: 1; padding: 11px; border-radius: 12px; font-weight: 700; font-size: 14px; font-family: 'Baloo 2', sans-serif;
            cursor: pointer; text-decoration: none; text-align: center; border: none;
        }
        .modal-btn-cancel { background: #f1dcc4; color: #7a2c11; }
        .modal-btn-confirm { background: linear-gradient(135deg, #d4a017, #c1440e); color: white; }
        .modal-btn-danger { background: #c1440e; color: white; }

        /* ===== Isi halaman ===== */
        .content { max-width: 1050px; margin: 30px auto 0; padding: 0 20px; }

        .box {
            background: rgba(255, 253, 248, 0.95); border: 2px solid #f1dcc4; border-radius: 18px;
            padding: 24px 28px; box-shadow: 0 10px 30px rgba(193, 68, 14, 0.12); margin-bottom: 24px;
        }
        .box h1 { color: #7a2c11; font-size: 24px; margin-bottom: 6px; }
        .box p { color: #9a5a3a; font-size: 14px; }

        .section-title { color: #7a2c11; font-size: 18px; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; }
        .count { font-size: 12px; font-weight: 700; color: #c1440e; background: #fff0e0; padding: 3px 10px; border-radius: 20px; }

        .page-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
        .page-head h1 { color: #7a2c11; font-size: 26px; }

        /* Tombol */
        .btn {
            display: inline-block; padding: 10px 20px; border-radius: 12px; border: 2px solid transparent; cursor: pointer;
            font-family: inherit; font-weight: 700; font-size: 14px; text-decoration: none; transition: all 0.2s ease;
        }
        .btn-primary { background: linear-gradient(135deg, #d4a017, #c1440e); color: white; box-shadow: 0 6px 14px rgba(193, 68, 14, 0.25); }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-outline { background: white; border-color: #d4a017; color: #c1440e; }
        .btn-outline:hover { background: #fff0e0; }
        .btn-danger { background: #fdeae2; border-color: #f3c3b0; color: #c1440e; }
        .btn-danger:hover { background: #c1440e; border-color: #c1440e; color: white; }
        .btn-sm { padding: 6px 14px; font-size: 12.5px; border-radius: 10px; }

        /* Formulir */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 18px; margin-bottom: 18px; }
        .field.full { grid-column: 1 / -1; }
        .field label { display: block; font-weight: 700; font-size: 13.5px; color: #7a2c11; margin-bottom: 6px; }
        .field input, .field textarea, .field select {
            width: 100%; padding: 10px 12px; border: 2px solid #f1dcc4; border-radius: 12px; background: white;
            font-family: inherit; font-size: 14.5px; color: #7a2c11; outline: none;
        }
        .field input:focus, .field textarea:focus, .field select:focus { border-color: #d4a017; }
        .field input[type="file"] { padding: 8px; }
        .hint { font-size: 12px; color: #a89383; margin-top: 5px; }
        .form-actions { display: flex; gap: 10px; flex-wrap: wrap; }

        .flash { background: #e6f4ea; color: #2e7d32; padding: 12px 16px; border-radius: 12px; font-weight: 700; font-size: 14px; margin-bottom: 18px; }
        .flash.error { background: #fdeae2; color: #c1440e; }
        .notice { background: #fff6df; color: #8a6a1d; padding: 12px 16px; border-radius: 12px; font-size: 13.5px; line-height: 1.5; margin-bottom: 18px; }

        /* Tabel */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th { text-align: left; font-size: 12.5px; color: #9a5a3a; border-bottom: 2px solid #f1dcc4; padding: 10px 8px; white-space: nowrap; }
        tbody td { padding: 11px 8px; font-size: 13.5px; color: #7a2c11; border-bottom: 1px solid #f6ebdd; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        td.aksi { white-space: nowrap; display: flex; gap: 8px; align-items: center; }
        .thumb { width: 44px; height: 44px; object-fit: contain; border-radius: 8px; display: block; }
        .muted { color: #a89383; }

        .nilai-score { font-weight: 800; padding: 3px 12px; border-radius: 8px; font-size: 13px; display: inline-block; }
        .nilai-score.baik { color: #2e7d32; background: #e6f4ea; }
        .nilai-score.cukup { color: #b8860b; background: #fff6df; }
        .nilai-score.kurang { color: #c1440e; background: #fdeae2; }

        @media (max-width: 700px) { .form-grid { grid-template-columns: 1fr; } .navbar { padding: 14px 16px; } }
    </style>

    @stack('styles')
</head>

<body>

@php($guru = $guru ?? \App\Models\Guru::find(session('guru_id')))

<div class="navbar">
    <a href="/dashboard/guru" class="brand">Rare<span>Bali</span></a>

    <div class="user-area">
        <div class="user-info">
            <div class="name">{{ $guru->nama }}</div>
            <div class="role">Guru</div>
        </div>

        <form action="/profile/foto" method="POST" enctype="multipart/form-data" id="fotoForm">
            @csrf
            <label class="avatar-label">
                @if ($guru->foto)
                    <img src="{{ asset('storage/' . $guru->foto) }}" class="avatar" alt="Foto profil">
                @else
                    <div class="avatar">{{ mb_strtoupper(mb_substr($guru->nama, 0, 1)) }}</div>
                @endif
                <input type="file" name="foto" accept="image/*" onchange="document.getElementById('fotoForm').submit()">
            </label>
        </form>

        <button class="menu-trigger" onclick="document.getElementById('logoutModal').classList.add('open')" title="Menu">⋮</button>
    </div>
</div>

<!-- Konfirmasi keluar -->
<div class="modal-overlay" id="logoutModal">
    <div class="modal-box">
        <h3>Yakin ingin keluar?</h3>
        <p>Kamu perlu masuk lagi untuk mengelola kelas.</p>
        <div class="modal-actions">
            <button class="modal-btn-cancel" onclick="document.getElementById('logoutModal').classList.remove('open')">Batal</button>
            <a href="/logout" class="modal-btn-confirm">Ya, Keluar</a>
        </div>
    </div>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>