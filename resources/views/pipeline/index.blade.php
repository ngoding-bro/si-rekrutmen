@extends('layouts.app')
@section('title', 'Pipeline')
@section('content')
@php $warna = ['diproses' => '#9C98C9', 'lulus_administrasi' => '#47429A', 'wawancara' => '#0DAEC4', 'diterima' => '#14A38B', 'ditolak' => '#F25C54']; @endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div><h3 class="mb-0">Pipeline lamaran</h3><div class="text-muted small">Seret kartu ke kolom lain untuk mengubah status. Perubahan langsung tersimpan.</div></div>
    <form method="GET"><select name="lowongan" class="form-select" onchange="this.form.submit()">
        <option value="">Semua lowongan</option>
        @foreach($lowongans as $id => $judul)<option value="{{ $id }}" @selected(request('lowongan') == $id)>{{ $judul }}</option>@endforeach
    </select></form>
</div>

<div class="kb">
    @foreach(\App\Models\Lamaran::STATUS as $kode => $label)
        <section class="kb-col">
            <div class="kb-head"><span class="d-flex align-items-center gap-2"><i class="kb-dot" style="background:{{ $warna[$kode] }}"></i>{{ $label }}</span>
                <span class="badge text-bg-light border kb-count">{{ ($kolom[$kode] ?? collect())->count() }}</span></div>
            <div class="kb-body" data-status="{{ $kode }}">
                @foreach($kolom[$kode] ?? [] as $l)
                    <article class="kb-card" draggable="true" data-id="{{ $l->id }}" data-url="{{ route('pipeline.status', $l) }}">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="avatar bg-secondary-subtle d-flex align-items-center justify-content-center fw-bold text-secondary" style="width:34px;height:34px">{{ strtoupper(substr($l->pelamar->nama, 0, 1)) }}</div>
                            <a href="{{ route('pelamar.show', $l->pelamar) }}" class="fw-semibold text-decoration-none text-dark">{{ $l->pelamar->nama }}</a>
                        </div>
                        <div class="small text-muted mb-2">{{ $l->lowongan->judul }}</div>
                        <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                            <span><i class="bi bi-calendar3"></i> {{ $l->tanggal_lamar->translatedFormat('d M') }}</span>
                            <span><i class="bi bi-clipboard-check"></i> {{ $l->seleksis_count }} tahap</span>
                        </div>
                        <select class="form-select form-select-sm kb-move" aria-label="Pindahkan ke">
                            @foreach(\App\Models\Lamaran::STATUS as $k2 => $l2)<option value="{{ $k2 }}" @selected($k2 === $kode)>{{ $l2 }}</option>@endforeach
                        </select>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection
