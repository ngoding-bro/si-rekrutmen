@extends('layouts.app')
@section('title', 'Posisi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Posisi</h3>
    <a href="{{ route('posisi.create') }}" class="btn btn-primary">Tambah posisi</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Nama</th><th>Departemen</th><th>Jumlah Lowongan</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $p)
        <tr><td>{{ $items->firstItem() + $loop->index }}</td><td>{{ $p->nama }}</td><td>{{ $p->departemen }}</td>
            <td>{{ $p->lowongans_count }}</td>
            <td class="text-end"><a href="{{ route('posisi.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <x-delete :action="route('posisi.destroy', $p)" /></td></tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada posisi. Tambahkan posisi pertama.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
