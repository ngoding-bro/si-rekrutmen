@extends('layouts.app')
@section('title', ($item->exists ? 'Edit' : 'Tambah') . ' Lamaran')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $item->exists ? 'Edit' : 'Tambah' }} Lamaran</h4>
    <form method="POST" action="{{ $item->exists ? route('lamaran.update', $item) : route('lamaran.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <x-select name="pelamar_id" label="Pelamar" :options="$pelamars" :value="$item->pelamar_id" />
        <x-select name="lowongan_id" label="Lowongan" :options="$lowongans" :value="$item->lowongan_id" />
        <div class="row">
            <div class="col-md-6"><x-select name="status" label="Status" :options="\App\Models\Lamaran::STATUS" :value="$item->status ?? 'diproses'" /></div>
            <div class="col-md-6"><x-input name="tanggal_lamar" type="date" label="Tanggal lamar" :value="($item->tanggal_lamar ?? now())->format('Y-m-d')" /></div>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('lamaran.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
