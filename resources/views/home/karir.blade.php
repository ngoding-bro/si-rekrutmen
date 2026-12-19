@extends('layouts.public')
@section('title', $l->judul)
@section('content')
<div class="container py-4 py-lg-5">
    <a href="{{ route('karir.index') }}" class="btn btn-outline-secondary btn-sm mb-4"><i class="bi bi-arrow-left"></i> Semua lowongan</a>
    <div class="row g-4">
        <div class="col-lg-7">
            <span class="dept">{{ $l->posisi->departemen }}</span>
            <h1 class="mt-3 mb-2 detail-title">{{ $l->judul }}</h1>
            <div class="text-muted mb-4">Posisi: {{ $l->posisi->nama }}</div>

            <div class="row g-3 mb-4">
                @foreach([
                    ['geo-alt', 'Lokasi', $l->lokasi], ['briefcase', 'Tipe kerja', $l->tipe], ['cash-stack', 'Gaji', $l->gaji ?: 'Dibahas saat wawancara'],
                    ['person-plus', 'Kuota', $l->kuota . ' orang'], ['calendar-check', 'Ditutup', $l->tanggal_tutup->translatedFormat('d M Y')], ['people', 'Pelamar', $l->lamarans_count . ' orang'],
                ] as [$ic, $lb, $val])
                    <div class="col-6 col-sm-4"><div class="fact"><i class="bi bi-{{ $ic }}"></i><div><div class="small text-muted">{{ $lb }}</div><strong>{{ $val }}</strong></div></div></div>
                @endforeach
            </div>

            <h4>Tentang pekerjaan ini</h4>
            <p class="text-muted">{{ $l->deskripsi ?: 'Belum ada deskripsi untuk lowongan ini.' }}</p>

            @if($l->persyaratan)
                <h4 class="mt-4">Persyaratan</h4>
                <ul class="req-list">
                    @foreach(preg_split('/\R/', trim($l->persyaratan)) as $r)@if(trim($r) !== '')<li><i class="bi bi-check-circle-fill"></i>{{ $r }}</li>@endif @endforeach
                </ul>
            @endif

            @if($l->posisi->deskripsi)
                <h4 class="mt-4">Tentang posisi {{ $l->posisi->nama }}</h4>
                <p class="text-muted">{{ $l->posisi->deskripsi }}</p>
            @endif

            <div class="note-box mt-4"><i class="bi bi-info-circle me-2"></i>Setelah melamar, kamu bisa memantau statusnya di halaman
                <a href="{{ route('status') }}">Cek status</a>. Pelajari tahapannya di <a href="{{ route('cara') }}">panduan melamar</a>.</div>
        </div>

        <div class="col-lg-5">
            <div class="card apply-card"><div class="card-body p-4">
                @if(session('applied'))
                    <div class="text-center py-3">
                        <svg class="success-check" viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="M15 27l8 8 15-17"/></svg>
                        <h4 class="mt-3">Lamaran terkirim</h4>
                        <p class="text-muted">Terima kasih, {{ session('applied') }}. Tim rekrutmen akan memeriksa CV-mu. Pantau perkembangannya di halaman cek status.</p>
                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <a href="{{ route('status') }}" class="btn btn-primary">Cek status</a>
                            <a href="{{ route('karir.index') }}" class="btn btn-outline-secondary">Cari lowongan lain</a>
                        </div>
                    </div>
                @elseif(! $l->terbuka)
                    <div class="text-center py-3">
                        <i class="bi bi-lock fs-1 text-muted"></i>
                        <h4 class="mt-2">Lowongan sudah ditutup</h4>
                        <p class="text-muted">Lihat lowongan lain yang masih dibuka.</p>
                        <a href="{{ route('karir.index') }}" class="btn btn-primary">Lihat lowongan</a>
                    </div>
                @else
                    <h4 class="mb-3">Kirim lamaran</h4>
                    <form method="POST" enctype="multipart/form-data" action="{{ route('karir.apply', $l) }}">
                        @csrf
                        <x-input name="nama" label="Nama lengkap" />
                        <x-input name="email" type="email" label="Email" />
                        <x-input name="telepon" label="Nomor telepon" placeholder="Nomor telepon aktif" />
                        <x-select name="pendidikan" label="Pendidikan terakhir" :options="\App\Models\Pelamar::PENDIDIKAN" />
                        <div class="mb-3">
                            <label class="form-label" for="cv">CV (PDF, DOC, DOCX; maks 4 MB)</label>
                            <input type="file" name="cv" id="cv" accept=".pdf,.doc,.docx" class="form-control @error('cv') is-invalid @enderror">
                            @error('cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button class="btn btn-sun w-100 py-2">Kirim lamaran</button>
                        <div class="form-text text-center mt-2">Email dan nomor telepon dipakai untuk mengecek status lamaran.</div>
                    </form>
                @endif
            </div></div>
        </div>
    </div>

    @if($related->count())
        <h3 class="mt-5 mb-3">Lowongan lain di {{ $l->posisi->departemen }}</h3>
        <div class="job-grid">@foreach($related as $l)@include('home._job')@endforeach</div>
    @endif
</div>
@endsection
