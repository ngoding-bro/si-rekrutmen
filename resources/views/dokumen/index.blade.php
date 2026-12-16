@extends('layouts.app')
@section('title', 'Dokumen')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Dokumen Pelamar</h3>
    <a href="{{ route('dokumen.create') }}" class="btn btn-primary">Unggah dokumen</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Pelamar</th><th>Jenis</th><th>File</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $d)
        <tr><td>{{ $items->firstItem() + $loop->index }}</td><td>{{ $d->pelamar->nama }}</td>
            <td><span class="badge text-bg-light border">{{ $d->jenis }}</span></td>
            <td><a href="{{ $d->url }}" target="_blank">{{ $d->nama_asli }}</a></td>
            <td class="text-end"><a href="{{ route('dokumen.edit', $d) }}" class="btn btn-sm btn-outline-primary">Ganti</a>
                <x-delete :action="route('dokumen.destroy', $d)" /></td></tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada dokumen. Unggah CV atau ijazah pelamar.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
