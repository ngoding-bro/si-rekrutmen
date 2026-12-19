@extends('layouts.public')
@section('title', 'Lowongan Kerja')
@section('content')
<section class="page-head">
    <div class="container">
        <h1>Lowongan kerja</h1>
        <p class="lead text-muted mb-0">Cari berdasarkan kata kunci, departemen, atau tipe pekerjaan.</p>
    </div>
</section>

<div class="container pb-5">
    <div class="row g-4">
        <aside class="col-lg-3">
            <form method="GET" class="card filter-card" data-live>
                <div class="card-body">
                    <label class="form-label" for="q">Kata kunci</label>
                    <input id="q" name="q" value="{{ request('q') }}" class="form-control mb-3" placeholder="Judul atau posisi">

                    <div class="form-label">Departemen</div>
                    <div class="mb-3">
                        <label class="opt"><input type="radio" name="dept" value="" @checked(! request('dept')) onchange="this.form.submit()"> Semua departemen</label>
                        @foreach($departemens as $d)
                            <label class="opt"><input type="radio" name="dept" value="{{ $d }}" @checked(request('dept') === $d) onchange="this.form.submit()"> {{ $d }}</label>
                        @endforeach
                    </div>

                    <label class="form-label" for="tipe">Tipe kerja</label>
                    <select id="tipe" name="tipe" class="form-select mb-3" onchange="this.form.submit()">
                        <option value="">Semua tipe</option>
                        @foreach(\App\Models\Lowongan::TIPE as $k => $v)<option value="{{ $k }}" @selected(request('tipe') === $k)>{{ $v }}</option>@endforeach
                    </select>

                    <label class="form-label" for="sort">Urutkan</label>
                    <select id="sort" name="sort" class="form-select mb-3" onchange="this.form.submit()">
                        @foreach(['' => 'Terbaru', 'segera' => 'Segera berakhir', 'kuota' => 'Kuota terbanyak', 'populer' => 'Paling banyak dilamar'] as $k => $v)
                            <option value="{{ $k }}" @selected((request('sort') ?? '') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>

                    <label class="opt mb-3"><input type="checkbox" name="semua" value="1" @checked(request()->boolean('semua')) onchange="this.form.submit()"> Tampilkan yang sudah ditutup</label>
                    <a href="{{ route('karir.index') }}" class="btn btn-outline-secondary w-100">Atur ulang</a>
                </div>
            </form>
        </aside>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="fw-semibold">{{ $lowongans->total() }} lowongan ditemukan</div>
                @if($lowongans->total())<div class="small text-muted">Menampilkan {{ $lowongans->firstItem() }} sampai {{ $lowongans->lastItem() }}</div>@endif
            </div>
            <div class="job-grid job-grid-2">
                @forelse($lowongans as $l)@include('home._job')
                @empty
                    <div class="empty-state"><i class="bi bi-search"></i><h4>Tidak ada lowongan yang cocok</h4>
                        <p class="text-muted">Coba kata kunci lain atau longgarkan filter.</p>
                        <a href="{{ route('karir.index') }}" class="btn btn-primary">Atur ulang filter</a></div>
                @endforelse
            </div>
            <div class="mt-4">{{ $lowongans->links() }}</div>
        </div>
    </div>
</div>
@endsection
