<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - RareBali</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Baloo 2', 'Segoe UI', Arial, sans-serif;
        }

        html, body {
            height: 100%;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px;
            background:
                linear-gradient(135deg, rgba(255, 243, 224, 0.6) 0%, rgba(255, 216, 184, 0.6) 100%),
                url('{{ asset('images/sekolah.png') }}') center center / cover no-repeat;
            background-attachment: fixed;
            position: relative;
            overflow-x: hidden;
        }

        /* Bunga jepun (kamboja) melayang */
        .petal {
            position: fixed;
            top: -60px;
            width: 36px;
            height: 36px;
            object-fit: cover;
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
            opacity: 0.85;
            mix-blend-mode: multiply;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.12));
            animation: floatDown linear infinite;
        }

        @keyframes floatDown {
            0% { transform: translateY(0) translateX(0) rotate(0deg); }
            50% { transform: translateY(50vh) translateX(30px) rotate(180deg); }
            100% { transform: translateY(105vh) translateX(-20px) rotate(360deg); }
        }

        .login-box {
            width: 400px;
            max-width: 90%;
            background: rgba(255, 253, 248, 0.93);
            padding: 38px 36px;
            border-radius: 28px;
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 45px rgba(122, 44, 17, 0.2);
            position: relative;
            z-index: 1;
            text-align: center;
            animation: popIn 0.5s ease;
        }

        @keyframes popIn {
            from { opacity: 0; transform: translateY(16px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .sparkle {
            position: absolute;
            font-size: 15px;
            opacity: 0.8;
            animation: sparkleTwinkle 2s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes sparkleTwinkle {
            0%, 100% { opacity: 0.3; transform: scale(0.8) rotate(0deg); }
            50% { opacity: 1; transform: scale(1.2) rotate(20deg); }
        }

        .logo-badge {
            width: 84px;
            height: 84px;
            margin: 0 auto 14px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            background: linear-gradient(145deg, #ffe1a8, #ffcf7a);
            box-shadow: 0 8px 18px rgba(212, 160, 23, 0.35);
        }

        .logo-img {
            display: block;
            max-width: 100%;
            height: 96px;
            object-fit: contain;
            margin: 0 auto 14px;
        }

        h1 {
            color: #7a2c11;
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        h1 span {
            color: #d4a017;
        }

        .subtitle {
            color: #7a4a30;
            font-weight: 600;
            font-size: 13.5px;
            margin-bottom: 26px;
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 6px;
            font-weight: 700;
            font-size: 13.5px;
            color: #7a2c11;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #f1dcc4;
            border-radius: 14px;
            margin-bottom: 18px;
            outline: none;
            font-size: 15px;
            font-family: 'Baloo 2', sans-serif;
            color: #7a2c11;
            background: white;
            transition: border-color 0.2s ease;
        }

        input:focus {
            border-color: #d4a017;
            box-shadow: 0 0 0 3px rgba(212, 160, 23, 0.15);
        }

        .hint {
            text-align: left;
            font-size: 11.5px;
            color: #a89383;
            margin-top: -12px;
            margin-bottom: 18px;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #d4a017, #c1440e);
            color: white;
            font-size: 16px;
            font-weight: 700;
            font-family: 'Baloo 2', sans-serif;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(193, 68, 14, 0.3);
            transition: all 0.25s ease;
        }

        button:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 22px rgba(193, 68, 14, 0.4);
        }

        button:active {
            transform: translateY(-1px) scale(0.98);
        }

        .error-box {
            background: #fdeae2;
            color: #c1440e;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
        }
    </style>
</head>

<body>

<div class="login-box">


    @if (file_exists(public_path('images/logo.png')))
        <img src="{{ asset('images/logo.png') }}" class="logo-img" alt="Logo RareBali">
    @else
        <div class="logo-badge">🌺</div>
    @endif

    <h1>Rare<span>Bali</span></h1>

    <p class="subtitle">Yuk, masuk untuk mulai belajar Basa Bali!</p>

    @if ($errors->any())
        <p class="error-box">{{ $errors->first() }}</p>
    @endif

    <form action="/login" method="POST">
        @csrf

        <label>Nama</label>
        <input type="text" name="username" placeholder="Masukkan nama kamu" value="{{ old('username') }}">

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password">
        <p class="hint">Siswa: gunakan NIS sebagai password.</p>

        <button type="submit">Masuk</button>

    </form>

</div>

</body>
</html>