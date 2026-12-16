<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | SI Rekrutmen</title>
    @include('partials.head')
</head>
<body>
@php
    $menus = [
        'Utama' => [['dashboard', 'Dashboard', 'grid-1x2']],
        'Data master' => [['posisi.index', 'Posisi', 'diagram-3'], ['lowongan.index', 'Lowongan', 'megaphone']],
        'Rekrutmen' => [['pelamar.index', 'Pelamar', 'people'], ['lamaran.index', 'Lamaran', 'file-earmark-person'],
            ['dokumen.index', 'Dokumen', 'folder2-open'], ['seleksi.index', 'Seleksi', 'clipboard-check']],
        'Analisis' => [['laporan', 'Laporan', 'bar-chart-line']],
    ];
@endphp
<div class="scrim" id="scrim"></div>
<div class="app">
    <aside class="side" id="side">
        <a href="{{ route('dashboard') }}" class="brand"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>SI Rekrutmen</a>
        <nav class="flex-grow-1">
            @foreach($menus as $grup => $daftar)
                <div class="grp">{{ $grup }}</div>
                @foreach($daftar as [$r, $label, $icon])
                    <a class="nav-i {{ request()->routeIs(str_replace('.index', '.*', $r)) ? 'on' : '' }}" href="{{ route($r) }}">
                        <i class="bi bi-{{ $icon }}"></i>{{ $label }}</a>
                @endforeach
            @endforeach
        </nav>
        <a href="{{ route('home') }}" class="side-foot"><i class="bi bi-box-arrow-up-right"></i>Lihat situs publik</a>
    </aside>
    <div class="main">
        <header class="topbar">
            <button class="btn btn-light d-lg-none" id="menuBtn" aria-label="Buka menu"><i class="bi bi-list fs-5"></i></button>
            <div class="topbar-title">@yield('title', 'Dashboard')</div>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="small fw-semibold d-none d-sm-inline">Admin</span><span class="avatar-admin">A</span>
            </div>
        </header>
        <main class="content">@yield('content')</main>
    </div>
</div>
@include('partials.foot')
</body>
</html>
