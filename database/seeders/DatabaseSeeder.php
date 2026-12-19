<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,       // akun admin untuk login
            RekrutmenSeeder::class,   // data contoh semua tabel (syarat soal: minimal 5 record per tabel)
        ]);
    }
}
