@extends('layouts.app')
@section('title', $item->nama)
@section('content')
<a href="{{ route('pelamar.index') }}" class="btn btn-sm btn-outline-secondary mb-3">Kembali</a>
<div class="row g-3">
    <div class="col-md-4"><div class="card shadow-sm"><div class="card-body text-center">
        @if($item->foto)<img src="{{ asset('storage/' . $item->foto) }}" class="rounded mb-3 img-fluid" alt="Foto {{ $item->nama }}">@endif
        <h5>{{ $item->nama }}</h5>
        <div class="text-muted">{{ $item->email }}</div><div class="text-muted">{{ $item->telepon }}</div>
        <div class="mt-2">{{ \App\Models\Pelamar::PENDIDIKAN[$item->pendidikan] ?? $item->pendidikan }}</div>
        <div class="small text-muted mt-2">{{ $item->alamat }}</div>
    </div></div></div>
    <div class="col-md-8">
        <div class="card shadow-sm mb-3"><div class="card-header bg-white fw-semibold">Dokumen</div><ul class="list-group list-group-flush">
            @forelse($item->dokumens as $d)
                <li class="list-group-item"><span class="badge text-bg-light border me-2">{{ $d->jenis }}</span>
                    <a href="{{ $d->url }}" target="_blank">{{ $d->nama_asli }}</a></li>
            @empty<li class="list-group-item text-muted">Belum ada dokumen.</li>@endforelse
        </ul></div>
        <div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Riwayat lamaran</div><ul class="list-group list-group-flush">
            @forelse($item->lamarans as $l)
                <li class="list-group-item d-flex justify-content-between">{{ $l->lowongan->judul }}
                    <span class="badge text-bg-{{ $l->badge }}">{{ $l->status_label }}</span></li>
            @empty<li class="list-group-item text-muted">Belum pernah melamar.</li>@endforelse
        </ul></div>
    </div>
</div>
@endsection
