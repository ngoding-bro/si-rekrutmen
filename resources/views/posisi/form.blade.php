@extends('layouts.app')
@section('title', ($item->exists ? 'Edit' : 'Tambah') . ' Posisi')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $item->exists ? 'Edit' : 'Tambah' }} Posisi</h4>
    <form method="POST" action="{{ $item->exists ? route('posisi.update', $item) : route('posisi.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <x-input name="nama" label="Nama posisi" :value="$item->nama" />
        <x-input name="departemen" label="Departemen" :value="$item->departemen" />
        <x-textarea name="deskripsi" label="Deskripsi" :value="$item->deskripsi" />
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('posisi.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
