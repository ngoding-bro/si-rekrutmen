<?php

namespace App\Console\Commands;

use App\Models\Lowongan;
use Illuminate\Console\Command;

class TutupLowonganKadaluarsa extends Command
{
    // Dijalankan dengan: php artisan lowongan:tutup-kadaluarsa
    protected $signature = 'lowongan:tutup-kadaluarsa';

    protected $description = 'Menutup lowongan berstatus buka yang tanggal tutupnya sudah lewat';

    public function handle(): int
    {
        $jumlah = Lowongan::where('status', 'buka')
            ->whereDate('tanggal_tutup', '<', today())
            ->update(['status' => 'tutup']);

        $this->info("{$jumlah} lowongan ditutup otomatis.");

        return self::SUCCESS;
    }
}
