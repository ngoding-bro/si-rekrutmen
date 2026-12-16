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
    <div class="container d-flex align-items-center gap-3 py-3">
        <a href="{{ route('home') }}" class="brand text-decoration-none"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>SI Rekrutmen</a>
        <div class="ms-auto d-flex align-items-center gap-1 gap-sm-3">
            <a href="{{ route('home') }}#lowongan" class="pub-link">Lowongan</a>
            <a href="{{ route('home') }}#cara" class="pub-link d-none d-sm-inline">Cara melamar</a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-3">Panel admin</a>
        </div>
    </div>
</nav>
@yield('content')
<footer class="pub-footer">
    <div class="container d-flex flex-wrap justify-content-between gap-2 py-4">
        <div class="fw-semibold">SI Rekrutmen</div>
        <div class="small opacity-75">Proyek EAS Pengembangan Aplikasi Web, dibuat dengan Laravel.</div>
    </div>
</footer>
@include('partials.foot')
</body>
</html>
