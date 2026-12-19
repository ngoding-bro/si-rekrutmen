<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Karir') | SI Rekrutmen</title>
    @include('partials.head')
</head>
<body class="pub">
<nav class="pub-nav" id="pubNav">
    <div class="container d-flex align-items-center gap-2 gap-sm-3 py-3">
        <a href="{{ route('home') }}" class="brand text-decoration-none"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span><span class="d-none d-sm-inline">SI Rekrutmen</span></a>
        <div class="ms-auto d-flex align-items-center gap-1">
            <a href="{{ route('karir.index') }}" class="pub-link {{ request()->routeIs('karir.*') ? 'on' : '' }}">Lowongan</a>
            <a href="{{ route('cara') }}" class="pub-link {{ request()->routeIs('cara') ? 'on' : '' }}">Cara melamar</a>
            <a href="{{ route('status') }}" class="pub-link {{ request()->routeIs('status*') ? 'on' : '' }}">Cek status</a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-3 ms-1 d-none d-md-inline-block">Panel admin</a>
        </div>
    </div>
</nav>
@yield('content')
<footer class="pub-footer">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="brand text-white mb-2"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>SI Rekrutmen</div>
                <p class="opacity-75 mb-0" style="max-width:26rem">Portal karir untuk melamar pekerjaan dan memantau proses seleksi, sekaligus panel admin untuk tim rekrutmen.</p>
            </div>
            <div class="col-6 col-md-3"><div class="fw-semibold mb-2">Pelamar</div>
                <ul class="list-unstyled foot-links">
                    <li><a href="{{ route('karir.index') }}">Semua lowongan</a></li>
                    <li><a href="{{ route('cara') }}">Cara melamar</a></li>
                    <li><a href="{{ route('status') }}">Cek status lamaran</a></li>
                </ul></div>
            <div class="col-6 col-md-4"><div class="fw-semibold mb-2">Tim rekrutmen</div>
                <ul class="list-unstyled foot-links">
                    <li><a href="{{ route('login') }}">Masuk admin</a></li>
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                </ul></div>
        </div>
        <div class="small opacity-50 mt-4 pt-3 border-top border-secondary-subtle">Proyek EAS Pengembangan Aplikasi Web, dibuat dengan Laravel.</div>
    </div>
</footer>
@include('partials.foot')
</body>
</html>
