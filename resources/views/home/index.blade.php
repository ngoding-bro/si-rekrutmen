@extends('layouts.public')
@section('title', 'Temukan Lowongan Kerja')
@section('content')

<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1 class="rise" style="--d:.05s">Kerja yang cocok untukmu, mulai dari satu lamaran.</h1>
            <p class="lead rise" style="--d:.15s">Pilih lowongan, unggah CV, lalu pantau tahap seleksimu tanpa perlu antre di kantor.</p>
            <form class="hero-search rise" style="--d:.25s" method="GET" action="{{ route('home') }}#lowongan">
                <i class="bi bi-search text-muted"></i>
                <input name="q" value="{{ request('q') }}" placeholder="Cari posisi, misalnya Developer atau Akuntan" aria-label="Cari lowongan">
                <button class="btn btn-sun px-4">Cari lowongan</button>
            </form>
            <div class="hero-facts rise" style="--d:.35s">
                <span><i class="bi bi-check-circle-fill"></i> Gratis untuk pelamar</span>
                <span><i class="bi bi-check-circle-fill"></i> Cukup unggah CV</span>
                <span><i class="bi bi-check-circle-fill"></i> Status lamaran jelas</span>
            </div>
        </div>
        <div class="scene-wrap rise" style="--d:.2s">
            @include('home.scene')
            <div class="chip-float chip-a"><i class="bi bi-megaphone-fill text-warning"></i>{{ $stats['lowongan'] }} lowongan sedang dibuka</div>
            <div class="chip-float chip-b"><i class="bi bi-check-circle-fill text-success"></i>Lamaran terkirim</div>
        </div>
    </div>
</section>

<section class="stats-strip">
    <div class="container"><div class="row g-4 text-center text-md-start">
        @foreach([['lowongan', 'Lowongan dibuka'], ['posisi', 'Posisi tersedia'], ['pelamar', 'Pelamar terdaftar'], ['diterima', 'Pelamar diterima']] as [$k, $label])
            <div class="col-6 col-md-3"><div class="stat-num" data-count="{{ $stats[$k] }}">0</div><div class="opacity-75">{{ $label }}</div></div>
        @endforeach
    </div></div>
</section>

<section class="py-5" id="lowongan">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="mb-1">Lowongan terbuka</h2>
                <div class="text-muted">
                    @if(request('q')) Hasil pencarian "{{ request('q') }}": {{ $lowongans->total() }} lowongan
                    @else {{ $lowongans->total() }} lowongan menunggu lamaranmu @endif
                </div>
            </div>
            @if(request('q'))<a href="{{ route('home') }}#lowongan" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i> Hapus pencarian</a>@endif
        </div>

        <div class="job-grid">
            @forelse($lowongans as $l)
                <a href="{{ route('karir.show', $l) }}" class="job-card">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <span class="dept">{{ $l->posisi->departemen }}</span>
                        <span class="small text-muted">{{ $l->lamarans_count }} pelamar</span>
                    </div>
                    <h3>{{ $l->judul }}</h3>
                    <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($l->deskripsi, 90) }}</p>
                    <div class="job-foot">
                        <span><i class="bi bi-person-plus"></i> Kuota {{ $l->kuota }}</span>
                        <span><i class="bi bi-hourglass-split"></i> Tutup {{ $l->tanggal_tutup->diffForHumans() }}</span>
                    </div>
                </a>
            @empty
                <div class="empty-state">
                    <i class="bi bi-search"></i>
                    <h4>Belum ada lowongan yang cocok</h4>
                    <p class="text-muted">Coba kata kunci lain, atau lihat semua lowongan yang sedang dibuka.</p>
                    <a href="{{ route('home') }}#lowongan" class="btn btn-primary">Lihat semua lowongan</a>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $lowongans->links() }}</div>
    </div>
</section>

<section class="py-5 bg-white border-top border-bottom" id="cara">
    <div class="container">
        <h2 class="mb-4">Empat langkah sampai diterima</h2>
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
@endsection
