@extends('layouts.app')
@section('title', ($item->exists ? 'Edit' : 'Tambah') . ' Seleksi')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $item->exists ? 'Edit' : 'Tambah' }} Seleksi</h4>
    <form method="POST" action="{{ $item->exists ? route('seleksi.update', $item) : route('seleksi.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <x-select name="lamaran_id" label="Lamaran" :options="$lamarans" :value="$item->lamaran_id" />
        <div class="row">
            <div class="col-md-4"><x-select name="tahap" label="Tahap" :options="\App\Models\Seleksi::TAHAP" :value="$item->tahap" /></div>
            <div class="col-md-4"><x-input name="nilai" type="number" label="Nilai (0-100)" :value="$item->nilai" /></div>
            <div class="col-md-4"><x-select name="hasil" label="Hasil" :options="\App\Models\Seleksi::HASIL" :value="$item->hasil ?? 'menunggu'" /></div>
        </div>
        <x-input name="tanggal_seleksi" type="date" label="Tanggal seleksi" :value="$item->tanggal_seleksi?->format('Y-m-d')" />
        <x-textarea name="catatan" label="Catatan" :value="$item->catatan" />
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('seleksi.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
