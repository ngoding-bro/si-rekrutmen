@extends('layouts.app')
@section('title', 'Lowongan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Lowongan</h3>
    <a href="{{ route('lowongan.create') }}" class="btn btn-primary">Tambah lowongan</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul lowongan"></div>
    <div class="col-md-3"><select name="status" class="form-select">
        <option value="">Semua status</option>
        <option value="buka" @selected(request('status') === 'buka')>Buka</option>
        <option value="tutup" @selected(request('status') === 'tutup')>Tutup</option></select></div>
    <div class="col-auto"><button class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('lowongan.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Judul</th><th>Posisi</th><th>Kuota</th><th>Periode</th><th>Pelamar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $l)
        <tr><td>{{ $items->firstItem() + $loop->index }}</td><td>{{ $l->judul }}</td><td>{{ $l->posisi->nama }}</td>
            <td>{{ $l->kuota }}</td>
            <td class="small">{{ $l->tanggal_buka->translatedFormat('d M Y') }} s/d {{ $l->tanggal_tutup->translatedFormat('d M Y') }}</td>
            <td>{{ $l->lamarans_count }}</td>
            <td><span class="badge text-bg-{{ $l->status === 'buka' ? 'success' : 'secondary' }}">{{ ucfirst($l->status) }}</span></td>
            <td class="text-end"><a href="{{ route('lowongan.edit', $l) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <x-delete :action="route('lowongan.destroy', $l)" /></td></tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada lowongan yang cocok.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
