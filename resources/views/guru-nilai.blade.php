@extends('layouts.guru')

@section('title', 'Rekap Nilai')

@push('styles')
<style>
    .summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 24px; }
    .summary .item {
        background: rgba(255, 253, 248, 0.95); border: 2px solid #f1dcc4; border-radius: 16px; padding: 18px 22px;
    }
    .summary .value { font-size: 26px; font-weight: 800; color: #7a2c11; line-height: 1.1; }
    .summary .label { font-size: 12.5px; color: #9a5a3a; }
    .summary .sub { font-size: 11px; color: #b08968; }

    .matrix th, .matrix td { text-align: center; }
    .matrix th:nth-child(2), .matrix td:nth-child(2) { text-align: left; }
    .matrix tfoot td { border-top: 2px solid #f1dcc4; font-weight: 800; }
</style>
@endpush

@section('content')

@php
    $kelas = fn ($n) => $n >= 90 ? 'baik' : ($n >= 70 ? 'cukup' : 'kurang');
@endphp

<div class="page-head">
    <h1>Rekap Nilai</h1>
    <a href="/dashboard/guru" class="btn btn-outline">Kembali</a>
</div>

<div class="summary">
    <div class="item">
        <div class="value">{{ $rataRata ?? '-' }}</div>
        <div class="label">Rata-rata Nilai</div>
        <div class="sub">latihan semua materi</div>
    </div>
    <div class="item">
        <div class="value">{{ $sudah }} <span class="muted" style="font-size:16px;">dari {{ $total }}</span></div>
        <div class="label">Siswa Sudah Latihan</div>
        <div class="sub">latihan semua materi</div>
    </div>
    <div class="item">
        <div class="value">{{ $total - $sudah }}</div>
        <div class="label">Siswa Belum Latihan</div>
        <div class="sub">latihan semua materi</div>
    </div>
</div>

<div class="box">
    <h2 class="section-title">Latihan Semua Materi</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Percobaan</th>
                    <th>Nilai Terakhir</th>
                    <th>Benar</th>
                    <th>Salah</th>
                    <th>Badge</th>
                    <th>Latihan Terakhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($baris as $b)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $b->siswa->nama }}</strong></td>
                        <td>{{ $b->siswa->nis }}</td>
                        <td>{{ $b->percobaan }}</td>
                        @if ($b->terakhir)
                            <td><span class="nilai-score {{ $kelas($b->terakhir->nilai) }}">{{ $b->terakhir->nilai }}</span></td>
                            <td>{{ $b->terakhir->benar }}</td>
                            <td>{{ $b->terakhir->salah }}</td>
                            <td>{{ $b->terakhir->badge }}</td>
                            <td class="muted">{{ $b->terakhir->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') }}</td>
                        @else
                            <td colspan="5" class="muted">Belum latihan</td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="9" class="muted">Belum ada data siswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="hint" style="margin-top:14px;">
        Nilai adalah persentase jawaban yang benar pada latihan terakhir siswa. Rata-rata dihitung dari latihan semua materi terakhir setiap siswa yang sudah berlatih.
    </p>
</div>

<div class="box">
    <h2 class="section-title">Latihan per Materi</h2>

    <div class="table-wrap">
        <table class="matrix">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    @foreach ($materis as $m)
                        <th>{{ preg_replace('/^Basa\s+/', '', $m->nama) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($baris as $b)
                    @php
                        $milik = $perMateri->get($b->siswa->id);
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $b->siswa->nama }}</strong></td>
                        @foreach ($materis as $m)
                            @php
                                $h = $milik ? $milik->get($m->id) : null;
                            @endphp
                            <td>
                                @if ($h)
                                    <span class="nilai-score {{ $kelas($h->nilai) }}">{{ $h->nilai }}</span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="{{ 2 + $materis->count() }}" class="muted">Belum ada data siswa.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td>Rata-rata</td>
                    @foreach ($materis as $m)
                        <td>{{ $rataMateri[$m->id] ?? '-' }}</td>
                    @endforeach
                </tr>
            </tfoot>
        </table>
    </div>

    <p class="hint" style="margin-top:14px;">
        Tiap kolom menunjukkan nilai terakhir siswa pada latihan yang dibuka dari halaman materi itu.
    </p>
</div>

@endsection