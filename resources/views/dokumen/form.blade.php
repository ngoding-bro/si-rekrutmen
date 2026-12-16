@extends('layouts.app')
@section('title', ($item->exists ? 'Ganti' : 'Unggah') . ' Dokumen')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $item->exists ? 'Ganti' : 'Unggah' }} Dokumen</h4>
    <form method="POST" enctype="multipart/form-data"
        action="{{ $item->exists ? route('dokumen.update', $item) : route('dokumen.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <x-select name="pelamar_id" label="Pelamar" :options="$pelamars" :value="$item->pelamar_id" />
        <x-select name="jenis" label="Jenis dokumen" :options="\App\Models\Dokumen::JENIS" :value="$item->jenis" />
        <div class="mb-3">
            <label class="form-label" for="file">File (pdf, doc, docx, jpg, png; maks 4 MB)</label>
            @if($item->exists)<div class="mb-2 small">File saat ini: <a href="{{ $item->url }}" target="_blank">{{ $item->nama_asli }}</a></div>@endif
            <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror">
            @if($item->exists)<div class="form-text">Kosongkan jika tidak ingin mengganti file.</div>@endif
            @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('dokumen.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
