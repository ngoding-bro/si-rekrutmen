@extends('layouts.app')
@section('title', 'Wawancara')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Jadwal Wawancara</h3>
    <a href="{{ route('wawancara.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah jadwal</a>
</div>
<div class="chips mb-3">
    @foreach(['mendatang' => 'Mendatang', 'selesai' => 'Sudah lewat', 'semua' => 'Semua'] as $k => $v)
        <a href="{{ route('wawancara.index', ['tampil' => $k]) }}" class="fchip {{ $tampil === $k ? 'on' : '' }}">{{ $v }}</a>
    @endforeach
</div>
<div class="card"><div class="table-responsive"><table class="table align-middle">
    <thead><tr><th>Waktu</th><th>Pelamar</th><th>Lowongan</th><th>Tempat</th><th>Pewawancara</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $w)
        <tr>
            <td><div class="fw-semibold">{{ $w->tanggal->translatedFormat('l, d M Y') }}</div>
                <div class="small text-muted">Pukul {{ $w->jam_singkat }}
                    @if($w->tanggal->isToday()) <span class="badge text-bg-warning ms-1">Hari ini</span>
                    @elseif($w->tanggal->isTomorrow()) <span class="badge text-bg-info ms-1">Besok</span>
                    @elseif($w->tanggal->isPast()) <span class="badge text-bg-secondary ms-1">Selesai</span>@endif</div></td>
            <td>{{ $w->lamaran->pelamar->nama }}</td><td>{{ $w->lamaran->lowongan->judul }}</td>
            <td>{{ $w->tempat }}</td><td>{{ $w->pewawancara }}</td>
            <td class="text-end"><a href="{{ route('wawancara.edit', $w) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Edit</a>
                <x-delete :action="route('wawancara.destroy', $w)" /></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-calendar-x d-block fs-1 mb-2 opacity-50"></i>Tidak ada jadwal pada tampilan ini.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
