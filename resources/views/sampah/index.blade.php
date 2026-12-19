@extends('layouts.app')
@section('title', 'Tempat Sampah')
@section('content')
<div class="mb-3"><h3 class="mb-0">Tempat sampah</h3>
    <div class="text-muted small">Lamaran yang dihapus berada di sini dan masih bisa dipulihkan.</div></div>
<div class="card"><div class="table-responsive"><table class="table align-middle">
    <thead><tr><th>Pelamar</th><th>Lowongan</th><th>Status terakhir</th><th>Dihapus</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $l)
        <tr><td>{{ $l->pelamar->nama }}</td><td>{{ $l->lowongan->judul }}</td>
            <td><span class="badge text-bg-{{ $l->badge }}">{{ $l->status_label }}</span></td>
            <td class="text-muted">{{ $l->deleted_at->diffForHumans() }}</td>
            <td class="text-end">
                <form action="{{ route('sampah.restore', $l->id) }}" method="POST" class="d-inline">@csrf @method('PATCH')
                    <button class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-counterclockwise"></i> Pulihkan</button></form>
                <x-delete :action="route('sampah.force', $l->id)" pesan="Dihapus permanen beserta data seleksi dan jadwal wawancaranya." />
            </td></tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-trash3 d-block fs-1 mb-2 opacity-50"></i>Tempat sampah kosong.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
