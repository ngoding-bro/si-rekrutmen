@extends('layouts.app')
@section('title', ($item->exists ? 'Edit' : 'Tambah') . ' Lowongan')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $item->exists ? 'Edit' : 'Tambah' }} Lowongan</h4>
    <form method="POST" action="{{ $item->exists ? route('lowongan.update', $item) : route('lowongan.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <x-select name="posisi_id" label="Posisi" :options="$posisis" :value="$item->posisi_id" />
        <x-input name="judul" label="Judul lowongan" :value="$item->judul" />
        <x-textarea name="deskripsi" label="Deskripsi" :value="$item->deskripsi" />
        <div class="row">
            <div class="col-md-4"><x-input name="lokasi" label="Lokasi" :value="$item->lokasi ?? 'Surabaya'" /></div>
            <div class="col-md-4"><x-select name="tipe" label="Tipe kerja" :options="\App\Models\Lowongan::TIPE" :value="$item->tipe ?? 'Penuh Waktu'" /></div>
            <div class="col-md-4"><x-input name="gaji" label="Kisaran gaji (opsional)" :value="$item->gaji" placeholder="Tulis kisaran gaji" /></div>
        </div>
        <x-textarea name="persyaratan" label="Persyaratan (satu baris untuk satu syarat)" :value="$item->persyaratan" />
        <div class="row">
            <div class="col-md-4"><x-input name="kuota" type="number" label="Kuota" :value="$item->kuota ?? 1" /></div>
            <div class="col-md-4"><x-select name="status" label="Status" :options="['buka' => 'Buka', 'tutup' => 'Tutup']" :value="$item->status ?? 'buka'" /></div>
        </div>
        <div class="row">
            <div class="col-md-4"><x-input name="tanggal_buka" type="date" label="Tanggal buka" :value="$item->tanggal_buka?->format('Y-m-d')" /></div>
            <div class="col-md-4"><x-input name="tanggal_tutup" type="date" label="Tanggal tutup" :value="$item->tanggal_tutup?->format('Y-m-d')" /></div>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('lowongan.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
