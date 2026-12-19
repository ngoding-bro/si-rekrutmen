@extends('layouts.app')
@section('title', ($item->exists ? 'Edit' : 'Tambah') . ' Jadwal Wawancara')
@section('content')
<div class="card"><div class="card-body">
    <h4 class="mb-3">{{ $item->exists ? 'Edit' : 'Tambah' }} Jadwal Wawancara</h4>
    <form method="POST" action="{{ $item->exists ? route('wawancara.update', $item) : route('wawancara.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <x-select name="lamaran_id" label="Lamaran" :options="$lamarans" :value="$item->lamaran_id" />
        <div class="row">
            <div class="col-md-6"><x-input name="tanggal" type="date" label="Tanggal" :value="$item->tanggal?->format('Y-m-d')" /></div>
            <div class="col-md-6"><x-input name="jam" type="time" label="Jam" :value="$item->exists ? $item->jam_singkat : null" /></div>
        </div>
        <x-input name="tempat" label="Tempat atau tautan" :value="$item->tempat" placeholder="Nama ruangan atau tautan online" />
        <x-input name="pewawancara" label="Pewawancara" :value="$item->pewawancara" />
        <x-textarea name="catatan" label="Catatan untuk pelamar (opsional)" :value="$item->catatan" />
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('wawancara.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
