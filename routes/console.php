<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Penjadwalan: setiap hari pukul 00:05 tutup lowongan yang sudah lewat tanggal tutupnya.
// Lihat daftar jadwal: php artisan schedule:list   |   Jalankan penjadwal: php artisan schedule:work
Schedule::command('lowongan:tutup-kadaluarsa')->dailyAt('00:05');
