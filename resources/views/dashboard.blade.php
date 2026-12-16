@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="welcome mb-4">
    <div>
        <h3 class="mb-1 text-white">Selamat datang kembali</h3>
        <div class="opacity-75">{{ now()->translatedFormat('l, d F Y') }}.
            @if($menunggu) Ada <strong class="text-warning">{{ $menunggu }} lamaran</strong> yang menunggu diproses. @else Semua lamaran sudah diproses. @endif</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('lowongan.create') }}" class="btn btn-sun"><i class="bi bi-plus-lg me-1"></i>Buat lowongan</a>
        <a href="{{ route('pelamar.create') }}" class="btn btn-light"><i class="bi bi-person-plus me-1"></i>Tambah pelamar</a>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach($stats as [$label, $n, $icon, $tone])
        <div class="col-6 col-xl-3"><div class="card stat-card">
            <div class="chip chip-{{ $tone }}"><i class="bi bi-{{ $icon }}"></i></div>
            <div><div class="stat-n" data-count="{{ $n }}">0</div><div class="text-muted small">{{ $label }}</div></div>
        </div></div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-5"><div class="card h-100">
        <div class="card-header bg-white fw-semibold">Lamaran per status</div>
        <div class="card-body">
            @php $total = max($perStatus->sum(), 1); $warna = ['diproses' => '#9C98C9', 'lulus_administrasi' => '#47429A', 'wawancara' => '#0DAEC4', 'diterima' => '#14A38B', 'ditolak' => '#F25C54']; @endphp
            @foreach(\App\Models\Lamaran::STATUS as $k => $label)
                @php $n = $perStatus[$k] ?? 0; @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1"><span>{{ $label }}</span><strong>{{ $n }}</strong></div>
                    <div class="bar"><i data-w="{{ round($n / $total * 100) }}" style="background:{{ $warna[$k] }}"></i></div>
                </div>
            @endforeach
        </div>
    </div></div>

    <div class="col-lg-7"><div class="card h-100">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Lamaran terbaru</span>
            <a href="{{ route('lamaran.index') }}" class="small text-decoration-none">Lihat semua</a>
        </div>
        <ul class="list-group list-group-flush">
            @forelse($terbaru as $l)
                <li class="list-group-item d-flex align-items-center gap-3 py-3">
                    <div class="avatar bg-secondary-subtle d-flex align-items-center justify-content-center fw-bold text-secondary">{{ strtoupper(substr($l->pelamar->nama, 0, 1)) }}</div>
                    <div class="flex-grow-1"><div class="fw-semibold">{{ $l->pelamar->nama }}</div>
                        <div class="small text-muted">{{ $l->lowongan->judul }} - {{ $l->tanggal_lamar->translatedFormat('d M Y') }}</div></div>
                    <span class="badge text-bg-{{ $l->badge }}">{{ $l->status_label }}</span>
                </li>
            @empty
                <li class="list-group-item text-center text-muted py-5">Belum ada lamaran masuk.</li>
            @endforelse
        </ul>
    </div></div>
</div>
@endsection
