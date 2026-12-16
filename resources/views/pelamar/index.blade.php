@extends('layouts.app')
@section('title', 'Pelamar')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Pelamar</h3>
    <a href="{{ route('pelamar.create') }}" class="btn btn-primary">Tambah pelamar</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email"></div>
    <div class="col-md-3"><select name="pendidikan" class="form-select">
        <option value="">Semua pendidikan</option>
        @foreach(\App\Models\Pelamar::PENDIDIKAN as $k => $v)
            <option value="{{ $k }}" @selected(request('pendidikan') === $k)>{{ $v }}</option>
        @endforeach</select></div>
    <div class="col-auto"><button class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('pelamar.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Pendidikan</th><th>Lamaran</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $p)
        <tr><td>{{ $items->firstItem() + $loop->index }}</td>
            <td>@if($p->foto)<img src="{{ asset('storage/' . $p->foto) }}" class="avatar" alt="Foto {{ $p->nama }}">
                @else<div class="avatar bg-secondary-subtle d-flex align-items-center justify-content-center fw-bold text-secondary">{{ strtoupper(substr($p->nama, 0, 1)) }}</div>@endif</td>
            <td>{{ $p->nama }}</td><td>{{ $p->email }}</td><td>{{ $p->telepon }}</td>
            <td>{{ \App\Models\Pelamar::PENDIDIKAN[$p->pendidikan] ?? $p->pendidikan }}</td><td>{{ $p->lamarans_count }}</td>
            <td class="text-end"><a href="{{ route('pelamar.show', $p) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                <a href="{{ route('pelamar.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <x-delete :action="route('pelamar.destroy', $p)" /></td></tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada pelamar yang cocok dengan pencarian.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
