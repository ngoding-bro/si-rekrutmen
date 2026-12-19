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
            ['pipeline', 'Pipeline', 'kanban'], ['seleksi.index', 'Seleksi', 'clipboard-check'], ['wawancara.index', 'Wawancara', 'calendar-event'],
            ['dokumen.index', 'Dokumen', 'folder2-open'], ['sampah.index', 'Tempat sampah', 'trash3']],
        'Analisis' => [['laporan', 'Laporan', 'bar-chart-line']],
    ];
    $nama = auth()->user()->name ?? 'Admin';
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
            <div class="dropdown ms-auto">
                <button class="btn p-0 border-0 d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-label="Menu akun">
                    <span class="small fw-semibold d-none d-sm-inline">{{ $nama }}</span>
                    <span class="avatar-admin">{{ strtoupper(substr($nama, 0, 1)) }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button></form></li>
                </ul>
            </div>
        </header>
        <main class="content">@yield('content')</main>
    </div>
</div>
@include('partials.foot')
@stack('scripts')
</body>
</html>
