@extends('layouts.public')
@section('title', 'Temukan Lowongan Kerja')
@section('content')

<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1 class="rise" style="--d:.05s">Kerja yang cocok untukmu, mulai dari satu lamaran.</h1>
            <p class="lead rise" style="--d:.15s">Pilih lowongan, unggah CV, lalu pantau tahap seleksimu tanpa perlu antre di kantor.</p>
            <form class="hero-search rise" style="--d:.25s" method="GET" action="{{ route('karir.index') }}">
                <i class="bi bi-search text-muted"></i>
                <input name="q" placeholder="{{ $posisis->isNotEmpty() ? 'Cari posisi, misalnya ' . $posisis->take(2)->join(' atau ') : 'Cari posisi' }}" aria-label="Cari lowongan">
                <button class="btn btn-sun px-4">Cari lowongan</button>
            </form>
            <div class="hero-facts rise" style="--d:.35s">
                <span><i class="bi bi-check-circle-fill"></i> Gratis untuk pelamar</span>
                <span><i class="bi bi-check-circle-fill"></i> Cukup unggah CV</span>
                <span><i class="bi bi-check-circle-fill"></i> Status bisa dicek kapan saja</span>
            </div>
        </div>
        <div class="scene-wrap rise" style="--d:.2s">
            @include('home.scene')
            <div class="chip-float chip-a"><i class="bi bi-megaphone-fill text-warning"></i>{{ $stats['lowongan'] }} lowongan sedang dibuka</div>
            <div class="chip-float chip-b"><i class="bi bi-people-fill text-success"></i>{{ $mingguIni }} lamaran masuk dalam 7 hari terakhir</div>
        </div>
    </div>
</section>

<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        @foreach([1, 2] as $_)
            @foreach($posisis as $p)<span><i class="bi bi-briefcase me-2"></i>{{ $p }}</span>@endforeach
        @endforeach
    </div>
</div>

<section class="stats-strip">
    <div class="container"><div class="row g-4 text-center text-md-start">
        @foreach([['lowongan', 'Lowongan dibuka'], ['posisi', 'Posisi tersedia'], ['pelamar', 'Pelamar terdaftar'], ['diterima', 'Pelamar diterima']] as [$k, $label])
            <div class="col-6 col-md-3"><div class="stat-num" data-count="{{ $stats[$k] }}">0</div><div class="opacity-75">{{ $label }}</div></div>
        @endforeach
    </div></div>
</section>

<section class="pt-5">
    <div class="container">
        <h2 class="mb-1">Jelajahi berdasarkan departemen</h2>
        <p class="text-muted mb-4">Pilih bidang yang paling dekat dengan keahlianmu.</p>
        <div class="dept-grid">
            @foreach($departemens as $nama => $d)
                <a href="{{ route('karir.index', ['dept' => $nama]) }}" class="dept-card">
                    <div class="dept-ic">{{ strtoupper(mb_substr($nama, 0, 1)) }}</div>
                    <div><div class="fw-bold">{{ $nama }}</div>
                        <div class="small text-muted">{{ $d['posisi'] }} posisi, {{ $d['buka'] }} lowongan dibuka</div></div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5" id="lowongan">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div><h2 class="mb-1">Lowongan terbaru</h2><div class="text-muted">Dibuka dalam beberapa pekan terakhir.</div></div>
            <a href="{{ route('karir.index') }}" class="btn btn-outline-primary">Lihat semua lowongan</a>
        </div>
        <div class="job-grid">
            @forelse($lowongans as $l)@include('home._job')
            @empty
                <div class="empty-state"><i class="bi bi-inbox"></i><h4>Belum ada lowongan dibuka</h4><p class="text-muted mb-0">Silakan cek kembali dalam beberapa hari.</p></div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5 bg-white border-top border-bottom" id="cara">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <h2 class="mb-0">Empat langkah sampai diterima</h2>
            <a href="{{ route('cara') }}" class="btn btn-outline-primary">Baca panduan lengkap</a>
        </div>
        <div class="steps">
            @foreach([
                ['Pilih lowongan', 'Cari posisi yang sesuai dengan keahlianmu.'],
                ['Kirim lamaran', 'Isi data diri singkat dan unggah CV.'],
                ['Ikuti seleksi', 'Administrasi, tes tulis, lalu wawancara.'],
                ['Terima hasil', 'Tim rekrutmen memperbarui status lamaranmu.'],
            ] as $i => [$judul, $isi])
                <div class="step"><div class="step-no">{{ $i + 1 }}</div><h4>{{ $judul }}</h4><p class="text-muted mb-0">{{ $isi }}</p></div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container"><div class="cta-band">
        <div><h2 class="text-white mb-1">Sudah melamar?</h2>
            <p class="mb-0 opacity-75">Cek posisi lamaranmu dengan email dan nomor telepon yang kamu pakai.</p></div>
        <a href="{{ route('status') }}" class="btn btn-sun btn-lg px-4">Cek status lamaran</a>
    </div></div>
</section>
@endsection
