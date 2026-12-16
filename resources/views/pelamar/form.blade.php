@extends('layouts.app')
@section('title', ($item->exists ? 'Edit' : 'Tambah') . ' Pelamar')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $item->exists ? 'Edit' : 'Tambah' }} Pelamar</h4>
    <form method="POST" enctype="multipart/form-data"
        action="{{ $item->exists ? route('pelamar.update', $item) : route('pelamar.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-6"><x-input name="nama" label="Nama lengkap" :value="$item->nama" /></div>
            <div class="col-md-6"><x-input name="email" type="email" label="Email" :value="$item->email" /></div>
            <div class="col-md-4"><x-input name="telepon" label="Telepon" :value="$item->telepon" /></div>
            <div class="col-md-4"><x-input name="tanggal_lahir" type="date" label="Tanggal lahir" :value="$item->tanggal_lahir?->format('Y-m-d')" /></div>
            <div class="col-md-4"><x-select name="pendidikan" label="Pendidikan terakhir" :options="\App\Models\Pelamar::PENDIDIKAN" :value="$item->pendidikan" /></div>
        </div>
        <x-textarea name="alamat" label="Alamat" :value="$item->alamat" />
        <div class="mb-3">
            <label class="form-label" for="foto">Foto (jpg/png, maks 2 MB)</label>
            @if($item->foto)
                <div class="mb-2"><img src="{{ asset('storage/' . $item->foto) }}" class="rounded" style="height:90px" alt="Foto saat ini">
                    <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapus_foto">
                        <label class="form-check-label" for="hapus_foto">Hapus foto ini</label></div></div>
            @endif
            <input type="file" name="foto" id="foto" accept="image/png,image/jpeg" class="form-control @error('foto') is-invalid @enderror">
            @if($item->foto)<div class="form-text">Pilih file baru untuk mengganti foto.</div>@endif
            @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('pelamar.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
