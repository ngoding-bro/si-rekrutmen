@extends('layouts.app')
@section('title', $item->nama)
@section('content')
<a href="{{ route('pelamar.index') }}" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="row g-3">
    <div class="col-md-4"><div class="card"><div class="card-body text-center">
        @if($item->foto)<img src="{{ asset('storage/' . $item->foto) }}" class="rounded mb-3 img-fluid" alt="Foto {{ $item->nama }}">
        @else<div class="avatar bg-secondary-subtle d-flex align-items-center justify-content-center fw-bold text-secondary mx-auto mb-3" style="width:84px;height:84px;font-size:2rem">{{ strtoupper(substr($item->nama, 0, 1)) }}</div>@endif
        <h4>{{ $item->nama }}</h4>
        <div class="text-muted">{{ $item->email }}</div><div class="text-muted">{{ $item->telepon }}</div>
        <span class="badge text-bg-light border mt-2">{{ \App\Models\Pelamar::PENDIDIKAN[$item->pendidikan] ?? $item->pendidikan }}</span>
        <div class="small text-muted mt-2">{{ $item->alamat }}</div>
        <a href="{{ route('pelamar.edit', $item) }}" class="btn btn-outline-primary btn-sm mt-3"><i class="bi bi-pencil-square"></i> Edit profil</a>
    </div></div></div>
    <div class="col-md-8">
        <div class="card mb-3"><div class="card-header bg-white fw-semibold">Dokumen</div><ul class="list-group list-group-flush">
            @forelse($item->dokumens as $d)
                <li class="list-group-item d-flex align-items-center gap-3"><i class="bi bi-file-earmark-text fs-4 text-muted"></i>
                    <div class="flex-grow-1"><a href="{{ $d->url }}" target="_blank" class="fw-semibold text-decoration-none">{{ $d->nama_asli }}</a>
                        <div class="small text-muted">{{ $d->jenis }}</div></div></li>
            @empty<li class="list-group-item text-muted">Belum ada dokumen.</li>@endforelse
        </ul></div>
        <div class="card"><div class="card-header bg-white fw-semibold">Riwayat lamaran dan seleksi</div><div class="card-body">
            @forelse($item->lamarans as $l)
                <div class="tl-item">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div><strong>{{ $l->lowongan->judul }}</strong><div class="small text-muted">Melamar {{ $l->tanggal_lamar->translatedFormat('d M Y') }}</div></div>
                        <span class="badge text-bg-{{ $l->badge }}">{{ $l->status_label }}</span>
                    </div>
                    @if($l->seleksis->count())
                        <div class="tl-steps">
                            @foreach($l->seleksis as $s)
                                <span class="tl-step tl-{{ $s->hasil }}"><i class="bi bi-{{ $s->hasil === 'lulus' ? 'check-circle-fill' : ($s->hasil === 'tidak_lulus' ? 'x-circle-fill' : 'clock') }}"></i>
                                    {{ $s->tahap }}@if($s->nilai !== null) <b>{{ $s->nilai }}</b>@endif</span>
                            @endforeach
                        </div>
                    @else
                        <div class="small text-muted mt-2">Belum masuk tahap seleksi.</div>
                    @endif
                </div>
            @empty<div class="text-muted">Belum pernah melamar.</div>@endforelse
        </div></div>
    </div>
</div>
@endsection
