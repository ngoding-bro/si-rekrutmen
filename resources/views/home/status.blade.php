@extends('layouts.public')
@section('title', 'Cek Status Lamaran')
@section('content')
<section class="page-head">
    <div class="container">
        <h1>Cek status lamaran</h1>
        <p class="lead text-muted mb-0">Masukkan email dan nomor telepon yang kamu pakai saat melamar.</p>
    </div>
</section>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card"><div class="card-body p-4">
                <form method="POST" action="{{ route('status.cek') }}">
                    @csrf
                    <x-input name="email" type="email" label="Email" />
                    <x-input name="telepon" label="Nomor telepon" placeholder="Nomor yang dipakai saat melamar" />
                    <button class="btn btn-primary w-100 py-2"><i class="bi bi-search me-1"></i>Cek status</button>
                </form>
                <div class="form-text mt-3">Belum melamar? <a href="{{ route('karir.index') }}">Lihat lowongan</a>.</div>
            </div></div>
        </div>

        <div class="col-lg-8">
            @if($pelamar)
                @php $alur = ['diproses', 'lulus_administrasi', 'wawancara', 'diterima']; @endphp
                <h3 class="mb-3">Halo, {{ $pelamar->nama }}</h3>
                @forelse($pelamar->lamarans as $l)
                    @php $idx = array_search($l->status, $alur); @endphp
                    <div class="card mb-3"><div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div><h4 class="mb-0">{{ $l->lowongan->judul }}</h4>
                                <div class="small text-muted">Melamar pada {{ $l->tanggal_lamar->translatedFormat('d F Y') }}</div></div>
                            <span class="badge text-bg-{{ $l->badge }}">{{ $l->status_label }}</span>
                        </div>

                        @if($l->status === 'ditolak')
                            <div class="note-box mt-3 mb-0">Mohon maaf, lamaranmu belum dapat dilanjutkan untuk lowongan ini. Terima kasih sudah melamar, dan semoga sukses di kesempatan berikutnya.</div>
                        @else
                            <div class="stepper">
                                @foreach(['Diproses', 'Lulus administrasi', 'Wawancara', 'Diterima'] as $i => $lb)
                                    <div class="stp {{ ($i < $idx || $l->status === 'diterima') ? 'done' : ($i === $idx ? 'now' : '') }}">{{ $lb }}</div>
                                @endforeach
                            </div>
                        @endif

                        @foreach($l->wawancaras as $wc)
                            <div class="note-box mt-3 mb-0"><i class="bi bi-calendar-event me-2"></i><strong>Jadwal wawancara:</strong>
                                {{ $wc->tanggal->translatedFormat('l, d F Y') }} pukul {{ $wc->jam_singkat }}, {{ $wc->tempat }}.
                                Pewawancara: {{ $wc->pewawancara }}.@if($wc->catatan) {{ $wc->catatan }}@endif</div>
                        @endforeach

                        <div class="fw-semibold small mt-3 mb-2">Tahap seleksi</div>
                        @if($l->seleksis->count())
                            <div class="tl-steps">
                                @foreach($l->seleksis as $s)
                                    <span class="tl-step tl-{{ $s->hasil }}"><i class="bi bi-{{ $s->hasil === 'lulus' ? 'check-circle-fill' : ($s->hasil === 'tidak_lulus' ? 'x-circle-fill' : 'clock') }}"></i>
                                        {{ $s->tahap }}: {{ \App\Models\Seleksi::HASIL[$s->hasil] ?? $s->hasil }}</span>
                                @endforeach
                            </div>
                        @else
                            <div class="small text-muted">Belum masuk tahap seleksi.</div>
                        @endif
                    </div></div>
                @empty
                    <div class="empty-state"><i class="bi bi-inbox"></i><h4>Belum ada lamaran</h4><a href="{{ route('karir.index') }}" class="btn btn-primary mt-2">Lihat lowongan</a></div>
                @endforelse
            @else
                <div class="empty-state"><i class="bi bi-person-check"></i><h4>Hasilnya akan tampil di sini</h4>
                    <p class="text-muted mb-0">Isi email dan nomor telepon, lalu tekan Cek status.</p></div>
            @endif
        </div>
    </div>
</div>
@endsection
