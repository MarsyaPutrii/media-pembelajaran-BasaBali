<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $teks['judul'] }} - RareBali</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Baloo 2', 'Segoe UI', Arial, sans-serif; }
        [hidden] { display: none !important; }

        body {
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(255, 243, 224, 0.82) 0%, rgba(255, 216, 184, 0.82) 100%),
                url('{{ asset('images/petualangan.png') }}') center center / cover no-repeat;
            background-attachment: fixed;
            padding-bottom: 60px;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(255, 253, 248, 0.95); padding: 16px 30px;
            box-shadow: 0 4px 15px rgba(193, 68, 14, 0.1);
        }
        .navbar .brand { font-size: 20px; font-weight: 800; color: #7a2c11; text-decoration: none; }
        .navbar .brand span { color: #d4a017; }

        .back-link {
            padding: 8px 16px; border: 2px solid #d4a017; border-radius: 10px; background: white;
            color: #c1440e; font-weight: 700; font-size: 13px; text-decoration: none; transition: all 0.2s ease;
        }
        .back-link:hover { background: linear-gradient(135deg, #d4a017, #c1440e); color: white; border-color: transparent; }

        .content { max-width: 800px; margin: 26px auto 0; padding: 0 20px; }

        .card-box {
            background: rgba(255, 253, 248, 0.95); border: 2px solid #f1dcc4; border-radius: 20px;
            box-shadow: 0 10px 30px rgba(193, 68, 14, 0.12);
        }

        /* Jalur level: bendera -> 10 titik -> hadiah */
        .path {
            display: flex; align-items: center; justify-content: center; margin-bottom: 18px;
            padding: 14px 18px; overflow-x: auto;
        }
        .path .end { font-size: 24px; flex: none; }
        .dot {
            width: 22px; height: 22px; border-radius: 50%; border: 3px solid #d4a017; background: white;
            flex: none; transition: all 0.3s ease;
        }
        .dot.current { background: #ffe1a8; transform: scale(1.3); }
        .dot.benar { background: #4caf50; border-color: #4caf50; }
        .dot.salah { background: #e8a33d; border-color: #e8a33d; }
        .link { width: 16px; height: 3px; background: #f1dcc4; flex: none; transition: background 0.5s ease; }
        .link.done { background: #d4a017; }
        .dot.current { animation: pulse 1.2s ease-in-out infinite; }
        @keyframes pulse { 50% { box-shadow: 0 0 0 7px rgba(212, 160, 23, 0.3); } }

        /* Bendera dan peti hadiah di ujung jalur */
        .end-img { width: 48px; height: 48px; object-fit: contain; flex: none; }
        .end-img.flag { transform-origin: 25% 90%; animation: sway 2.4s ease-in-out infinite; }
        .chest { animation: bob 2s ease-in-out infinite; }
        .chest.open { animation: chestOpen 1.5s ease forwards; }
        @keyframes sway { 0%, 100% { transform: rotate(-5deg); } 50% { transform: rotate(5deg); } }
        @keyframes bob { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-4px); } }
        @keyframes chestOpen {
            0% { transform: scale(1) rotate(0); }
            25% { transform: scale(1.4) rotate(-8deg); }
            50% { transform: scale(1.4) rotate(8deg); }
            75% { transform: scale(1.5) rotate(-5deg); }
            100% { transform: scale(1.55) rotate(0); filter: drop-shadow(0 0 14px #ffd84d); }
        }

        .qcard { padding: 26px 28px; margin-bottom: 18px; text-align: center; }
        .lang-select {
            appearance: none; -webkit-appearance: none; cursor: pointer;
            padding: 8px 34px 8px 16px; border: 2px solid #d4a017; border-radius: 10px; color: #c1440e;
            font-family: inherit; font-weight: 700; font-size: 13px; outline: none;
            background: white url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='16' height='16' fill='%23c1440e'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E") no-repeat right 10px center;
            transition: all 0.2s ease;
        }
        .lang-select:hover { background-color: #fff0e0; }

        .scope-label {
            text-align: center; color: #7a2c11; font-weight: 800; font-size: 17px; margin-bottom: 12px;
        }

        .qimg {
            display: block;
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin: 0 auto 10px;
        }

        .qno { color: #b08968; font-weight: 700; font-size: 13px; margin-bottom: 8px; }
        .qtext { color: #7a2c11; font-size: 21px; font-weight: 700; line-height: 1.4; margin-bottom: 20px; }

        .answer-row { display: flex; align-items: center; justify-content: center; gap: 12px; flex-wrap: wrap; }
        .alabel { color: #7a2c11; font-weight: 700; font-size: 14px; }

        .slot {
            position: relative; min-width: 220px; min-height: 48px; margin-left: 10px; padding: 8px 18px;
            display: flex; align-items: center; justify-content: center; border: 2px dashed #d4a017; border-radius: 12px;
            color: #b08968; font-size: 13px; cursor: pointer;
        }
        .slot::before {
            content: ""; position: absolute; left: -10px; top: 50%; transform: translateY(-50%);
            width: 16px; height: 16px; border-radius: 50%; border: 2px dashed #d4a017; background: #fff9f2;
        }
        .slot.filled {
            border: 2px solid transparent; background: linear-gradient(135deg, #d4a017, #c1440e);
            color: white; font-weight: 700; font-size: 16px; cursor: default;
        }
        .slot.filled::before { border: none; background: #d4a017; }
        .slot.pop { animation: pop 0.4s ease; }
        .slot.shake { animation: shake 0.45s ease; border-color: #c1440e; }
        @keyframes pop { 50% { transform: scale(1.08); } }
        @keyframes shake { 20%, 60% { transform: translateX(-6px); } 40%, 80% { transform: translateX(6px); } }

        .tray-label { color: #7a2c11; font-weight: 700; font-size: 13.5px; margin-bottom: 8px; text-align: center; }
        .tray {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px 18px; padding: 18px 22px;
            background: rgba(255, 253, 248, 0.95); border: 2px dashed #d4a017; border-radius: 16px;
        }
        .tray.locked .piece { opacity: 0.35; pointer-events: none; }

        /* Potongan jawaban berbentuk keping puzzle dengan tonjolan di kiri */
        .piece {
            position: relative; margin-left: 10px; padding: 12px 16px 12px 18px; display: flex; align-items: center; gap: 10px;
            background: linear-gradient(135deg, #d4a017, #c1440e); color: white; font-weight: 700; font-size: 16px;
            border-radius: 12px; cursor: grab; user-select: none; touch-action: none;
            box-shadow: 0 5px 12px rgba(193, 68, 14, 0.3);
        }
        .piece::before {
            content: ""; position: absolute; left: -10px; top: 50%; transform: translateY(-50%);
            width: 16px; height: 16px; border-radius: 50%; background: #d4a017;
        }
        .piece .huruf {
            width: 26px; height: 26px; border-radius: 50%; background: rgba(255, 255, 255, 0.9); color: #c1440e;
            display: flex; align-items: center; justify-content: center; font-size: 14px; flex: none;
        }
        .piece.selected { outline: 3px solid #7a2c11; }
        .piece.dragging { z-index: 50; cursor: grabbing; box-shadow: 0 12px 24px rgba(122, 44, 17, 0.4); }
        .piece.hint { animation: glow 1s ease-in-out infinite; }
        @keyframes glow { 50% { box-shadow: 0 0 0 6px rgba(255, 225, 168, 0.9); transform: scale(1.04); } }

        .feedback {
            margin-top: 18px; padding: 16px 20px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
        }
        .feedback .mascot { font-size: 40px; }
        .feedback .ftext-wrap { flex: 1; min-width: 200px; }
        .feedback .ftitle { color: #7a2c11; font-weight: 800; font-size: 17px; }
        .feedback .ftext { color: #9a5a3a; font-size: 13.5px; line-height: 1.5; }

        .btn {
            padding: 12px 24px; border-radius: 14px; font-weight: 700; font-size: 14.5px; text-decoration: none;
            border: 2px solid #d4a017; background: white; color: #c1440e; cursor: pointer; font-family: inherit;
        }
        .btn.primary { background: linear-gradient(135deg, #d4a017, #c1440e); color: white; border-color: transparent; box-shadow: 0 8px 18px rgba(193, 68, 14, 0.3); }

        .result { padding: 36px 28px; text-align: center; }
        .result .badge { font-size: 70px; margin-bottom: 6px; }
        .result h2 { color: #7a2c11; font-size: 24px; margin-bottom: 6px; }
        .result .skor { color: #9a5a3a; font-size: 16px; font-weight: 600; margin-bottom: 22px; }
        .btn-row { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

        #toast {
            position: fixed; bottom: 28px; left: 50%; transform: translate(-50%, 20px); opacity: 0;
            background: #7a2c11; color: white; padding: 10px 20px; border-radius: 20px; font-weight: 700; font-size: 14px;
            transition: all 0.3s ease; pointer-events: none; z-index: 60;
        }
        #toast.show { opacity: 1; transform: translate(-50%, 0); }

        .burst {
            position: fixed; top: -40px; width: 32px; height: 32px; border-radius: 50%; object-fit: cover;
            mix-blend-mode: multiply; pointer-events: none; z-index: 70; animation: fall 1.8s ease-in forwards;
        }
        @keyframes fall { to { transform: translateY(110vh) rotate(360deg); } }

        @media (max-width: 600px) {
            .tray { grid-template-columns: 1fr; }
            .qtext { font-size: 18px; }
            .slot { min-width: 180px; }
        }
    </style>
</head>

<body>

<div class="navbar">
    <a href="/dashboard/siswa" class="brand">Rare<span>Bali</span></a>
    <div style="display: flex; gap: 10px;">
        <select class="lang-select" aria-label="Bahasa" onchange="location.href='{{ $alamat }}?bahasa=' + this.value">
            <option value="ban" {{ $bahasa === 'ban' ? 'selected' : '' }}>Basa Bali</option>
            <option value="id" {{ $bahasa === 'id' ? 'selected' : '' }}>Bahasa Indonesia</option>
        </select>
        <a href="{{ $kembaliKe }}" class="back-link">{{ $teks['kembali'] }}</a>
    </div>
</div>

@include('partials.pratinjau-guru')

<div class="content">

@if (count($soals) === 0)
    <div class="card-box result">
        <div class="badge">🌱</div>
        <h2>{{ $teks['kosong_judul'] }}</h2>
        <p class="skor">{{ $teks['kosong_isi'] }}</p>
        <a href="{{ $kembaliKe }}" class="btn primary">{{ $teks['kembali'] }}</a>
    </div>
@else
    <div id="game">
        <div class="scope-label">{{ $judulMateri }}</div>

        <div class="card-box path" id="path"></div>

        <div class="card-box qcard">
            <img id="qimg" class="qimg" alt="" hidden>
            <div class="qno" id="qno"></div>
            <div class="qtext" id="qtext"></div>
            <div class="answer-row">
                <span class="alabel">{{ $teks['jawabanmu'] }}</span>
                <div class="slot" id="slot">{{ $teks['taruh'] }}</div>
            </div>
        </div>

        <div class="tray-label">🧩 {{ $teks['petunjuk'] }}</div>
        <div class="tray" id="tray"></div>

        <div class="card-box feedback" id="feedback" hidden>
            <div class="mascot" id="mascot"></div>
            <div class="ftext-wrap">
                <div class="ftitle" id="ftitle"></div>
                <div class="ftext" id="ftext"></div>
            </div>
            <button class="btn primary" id="nextBtn">{{ $teks['lanjut'] }}</button>
        </div>
    </div>

    <div class="card-box result" id="result" hidden>
        <div class="badge" id="rBadge">🏅</div>
        <h2 id="rNama">{{ $teks['selesai'] }}</h2>
        <p class="skor" id="rSkor"></p>
        <div class="btn-row">
            <button class="btn primary" onclick="location.reload()">{{ $teks['main_lagi'] }}</button>
            <a href="/dashboard/siswa" class="btn">{{ $teks['ke_dashboard'] }}</a>
        </div>
    </div>
@endif

</div>

<div id="toast"></div>

@if (count($soals) > 0)
<script>
    const SOALS = @json($soals);
    const T = @json($teks);
    const PETAL = @json(asset('images/bunga_kamboja.jpeg'));
    const IMG_FLAG = @json(file_exists(public_path('images/bendera.png')) ? asset('images/bendera.png') : null);
    const IMG_CHEST = @json(file_exists(public_path('images/peti_harta_karun.png')) ? asset('images/peti_harta_karun.png') : null);

    const pathEl = document.getElementById('path');
    const slot = document.getElementById('slot');
    const tray = document.getElementById('tray');
    const feedback = document.getElementById('feedback');
    const nextBtn = document.getElementById('nextBtn');
    const praise = T.pujian;

    let idx = 0, benar = 0, salah = 0, wrongNow = false, done = false;
    let selected = null, drag = null;

    function toast(msg) {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.classList.add('show');
        clearTimeout(t._h);
        t._h = setTimeout(() => t.classList.remove('show'), 1300);
    }

    // Bunga kamboja berjatuhan saat jawaban benar
    function burst() {
        for (let i = 0; i < 8; i++) {
            const img = document.createElement('img');
            img.src = PETAL;
            img.className = 'burst';
            img.style.left = (Math.random() * 90 + 5) + '%';
            img.style.animationDelay = (Math.random() * 0.5) + 's';
            document.body.appendChild(img);
            setTimeout(() => img.remove(), 2600);
        }
    }

    function renderPath() {
        const flag = IMG_FLAG
            ? '<img src="' + IMG_FLAG + '" class="end-img flag" alt="Mulai">'
            : '<span class="end">🚩</span>';
        const chest = IMG_CHEST
            ? '<img src="' + IMG_CHEST + '" class="end-img chest" id="chest" alt="Hadiah">'
            : '<span class="end chest" id="chest">🎁</span>';

        pathEl.innerHTML = flag;
        SOALS.forEach((s, i) => {
            pathEl.insertAdjacentHTML('beforeend',
                '<span class="link" id="link' + i + '"></span><div class="dot" id="dot' + i + '"></div>');
        });
        pathEl.insertAdjacentHTML('beforeend', '<span class="link" id="link' + SOALS.length + '"></span>' + chest);
    }

    function renderQuestion() {
        const q = SOALS[idx];
        done = false; wrongNow = false; selected = null;

        document.querySelectorAll('.dot.current').forEach(d => d.classList.remove('current'));
        document.getElementById('dot' + idx).classList.add('current');
        document.getElementById('link' + idx).classList.add('done');

        document.getElementById('qno').textContent = T.soal_ke.replace(':n', idx + 1).replace(':total', SOALS.length);

        const qimg = document.getElementById('qimg');
        if (q.gambar) { qimg.src = q.gambar; qimg.hidden = false; } else { qimg.hidden = true; }
        document.getElementById('qtext').textContent = q.pertanyaan;

        slot.textContent = T.taruh;
        slot.className = 'slot';
        feedback.hidden = true;
        tray.classList.remove('locked');
        tray.innerHTML = '';

        ['A', 'B', 'C', 'D'].forEach(h => {
            if (!q.opsi[h]) return;
            const p = document.createElement('div');
            p.className = 'piece';
            p.dataset.huruf = h;
            p.innerHTML = '<span class="huruf"></span><span class="isi"></span>';
            p.querySelector('.huruf').textContent = h;
            p.querySelector('.isi').textContent = q.opsi[h];
            tray.appendChild(p);
        });
    }

    function attempt(piece) {
        if (done) return;
        const q = SOALS[idx];
        const huruf = piece.dataset.huruf;

        if (huruf === q.jawaban) {
            done = true;
            if (!wrongNow) benar++;

            slot.textContent = huruf + '. ' + q.opsi[huruf];
            slot.classList.add('filled', 'pop');
            tray.classList.add('locked');
            tray.querySelectorAll('.hint').forEach(p => p.classList.remove('hint'));
            piece.classList.remove('selected');
            selected = null;

            document.getElementById('dot' + idx).classList.remove('current');
            document.getElementById('dot' + idx).classList.add(wrongNow ? 'salah' : 'benar');

            if (wrongNow) {
                document.getElementById('mascot').textContent = '🤗';
                document.getElementById('ftitle').textContent = T.judul_salah;
            } else {
                document.getElementById('mascot').textContent = '😄';
                document.getElementById('ftitle').textContent = praise[Math.floor(Math.random() * praise.length)];
                burst();
            }
            document.getElementById('ftext').textContent =
                T.jawaban_benar + ' ' + huruf + '. ' + q.opsi[huruf] + (q.penjelasan ? '. ' + q.penjelasan : '');

            nextBtn.textContent = (idx === SOALS.length - 1) ? T.lihat_hasil : T.lanjut;
            feedback.hidden = false;
            feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else {
            if (!wrongNow) {
                wrongNow = true;
                salah++;
                const benarPiece = tray.querySelector('[data-huruf="' + q.jawaban + '"]');
                if (benarPiece) benarPiece.classList.add('hint');
                toast(T.toast_salah);
            } else {
                toast(T.toast_ulang);
            }
            slot.classList.add('shake');
            setTimeout(() => slot.classList.remove('shake'), 450);
            piece.classList.remove('selected');
            selected = null;
        }
    }

    nextBtn.addEventListener('click', () => {
        idx++;
        if (idx < SOALS.length) renderQuestion(); else finish();
    });

    function finish() {
        const last = document.getElementById('link' + SOALS.length);
        if (last) last.classList.add('done');
        const chest = document.getElementById('chest');
        if (chest) chest.classList.add('open');
        burst();

        setTimeout(() => {
            document.getElementById('game').hidden = true;
            document.getElementById('result').hidden = false;
        }, 1600);

        document.getElementById('rSkor').textContent = T.benar + ' ' + benar + ' • ' + T.salah + ' ' + salah;

        fetch('/latihan/selesai', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ benar: benar, salah: salah })
        })
        .then(r => r.json())
        .then(d => {
            if (d.ok) {
                document.getElementById('rBadge').textContent = d.emoji;
                document.getElementById('rNama').textContent = d.badge;
            }
        })
        .catch(() => {});
    }

    // Ketuk potongan, lalu ketuk kotak jawaban (alternatif selain menyeret)
    slot.addEventListener('click', () => {
        if (selected) attempt(selected);
    });

    // Menyeret potongan (mouse maupun layar sentuh)
    tray.addEventListener('pointerdown', e => {
        const p = e.target.closest('.piece');
        if (!p) return;
        drag = { el: p, x: e.clientX, y: e.clientY, moved: false };
        p.setPointerCapture(e.pointerId);
    });

    tray.addEventListener('pointermove', e => {
        if (!drag) return;
        const dx = e.clientX - drag.x, dy = e.clientY - drag.y;
        if (!drag.moved && Math.hypot(dx, dy) > 6) {
            drag.moved = true;
            drag.el.classList.add('dragging');
        }
        if (drag.moved) drag.el.style.transform = 'translate(' + dx + 'px,' + dy + 'px)';
    });

    tray.addEventListener('pointerup', e => {
        if (!drag) return;
        const el = drag.el, moved = drag.moved;
        drag = null;
        el.classList.remove('dragging');
        el.style.transform = '';

        if (!moved) {
            if (selected) selected.classList.remove('selected');
            selected = (selected === el) ? null : el;
            if (selected) selected.classList.add('selected');
            return;
        }

        el.style.visibility = 'hidden';
        const target = document.elementFromPoint(e.clientX, e.clientY);
        el.style.visibility = '';

        if (target && target.closest('.slot')) attempt(el);
    });

    tray.addEventListener('pointercancel', () => {
        if (!drag) return;
        drag.el.classList.remove('dragging');
        drag.el.style.transform = '';
        drag = null;
    });

    renderPath();
    renderQuestion();
</script>
@endif

</body>
</html>