@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Laporan Pengolahan Data (Join)</h3>
    <a href="{{ route('laporan.export') }}" class="btn btn-outline-primary"><i class="bi bi-download me-1"></i>Unduh CSV</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white"><strong>Inner Join</strong> <span class="text-muted">- lamaran lengkap dengan pelamar, lowongan, dan posisi</span></div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Pelamar</th><th>Lowongan</th><th>Posisi</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>
        @foreach($inner as $r)
            <tr><td>{{ $r->pelamar }}</td><td>{{ $r->judul }}</td><td>{{ $r->posisi }}</td>
                <td>{{ \Carbon\Carbon::parse($r->tanggal_lamar)->translatedFormat('d M Y') }}</td>
                <td>{{ \App\Models\Lamaran::STATUS[$r->status] ?? $r->status }}</td></tr>
        @endforeach</tbody></table></div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white"><strong>Left Join</strong> <span class="text-muted">- semua lowongan dan jumlah pelamarnya, termasuk yang belum ada pelamar</span></div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Lowongan</th><th>Kuota</th><th>Status</th><th>Jumlah pelamar</th></tr></thead><tbody>
        @foreach($left as $r)
            <tr><td>{{ $r->judul }}</td><td>{{ $r->kuota }}</td><td>{{ ucfirst($r->status) }}</td>
                <td>{{ $r->total_pelamar }} @if($r->total_pelamar == 0)<span class="badge text-bg-warning">Belum ada pelamar</span>@endif</td></tr>
        @endforeach</tbody></table></div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white"><strong>Right Join</strong> <span class="text-muted">- semua lamaran dan jumlah tahap seleksinya, termasuk yang belum diseleksi</span></div>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Pelamar</th><th>Status lamaran</th><th>Tahap seleksi</th><th>Rata-rata nilai</th></tr></thead><tbody>
        @foreach($right as $r)
            <tr><td>{{ $r->nama }}</td><td>{{ \App\Models\Lamaran::STATUS[$r->status] ?? $r->status }}</td>
                <td>{{ $r->jumlah_tahap }} @if($r->jumlah_tahap == 0)<span class="badge text-bg-warning">Belum diseleksi</span>@endif</td>
                <td>{{ $r->rata_nilai !== null ? number_format($r->rata_nilai, 1) : '-' }}</td></tr>
        @endforeach</tbody></table></div>
</div>
@endsection
