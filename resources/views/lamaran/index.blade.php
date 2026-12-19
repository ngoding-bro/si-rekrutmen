@extends('layouts.app')
@section('title', 'Lamaran')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Lamaran</h3>
    <a href="{{ route('lamaran.create') }}" class="btn btn-primary">Tambah lamaran</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><select name="status" class="form-select" onchange="this.form.submit()">
        <option value="">Semua status</option>
        @foreach(\App\Models\Lamaran::STATUS as $k => $v)
            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
        @endforeach</select></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Pelamar</th><th>Lowongan</th><th>Tanggal</th><th>Tahap seleksi</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $l)
        <tr><td>{{ $items->firstItem() + $loop->index }}</td><td>{{ $l->pelamar->nama }}</td><td>{{ $l->lowongan->judul }}</td>
            <td>{{ $l->tanggal_lamar->translatedFormat('d M Y') }}</td><td>{{ $l->seleksis_count }}</td>
            <td><span class="badge text-bg-{{ $l->badge }}">{{ $l->status_label }}</span></td>
            <td class="text-end"><a href="{{ route('lamaran.edit', $l) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <x-delete :action="route('lamaran.destroy', $l)" pesan="Lamaran dipindahkan ke tempat sampah dan masih bisa dipulihkan." /></td></tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada lamaran.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
