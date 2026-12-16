@extends('layouts.app')
@section('title', 'Seleksi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Seleksi</h3>
    <a href="{{ route('seleksi.create') }}" class="btn btn-primary">Tambah seleksi</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Pelamar</th><th>Lowongan</th><th>Tahap</th><th>Nilai</th><th>Hasil</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $s)
        <tr><td>{{ $items->firstItem() + $loop->index }}</td><td>{{ $s->lamaran->pelamar->nama }}</td>
            <td>{{ $s->lamaran->lowongan->judul }}</td><td>{{ $s->tahap }}</td><td>{{ $s->nilai ?? '-' }}</td>
            <td><span class="badge text-bg-{{ ['lulus' => 'success', 'tidak_lulus' => 'danger'][$s->hasil] ?? 'secondary' }}">{{ \App\Models\Seleksi::HASIL[$s->hasil] ?? $s->hasil }}</span></td>
            <td class="text-end"><a href="{{ route('seleksi.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <x-delete :action="route('seleksi.destroy', $s)" /></td></tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data seleksi.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
