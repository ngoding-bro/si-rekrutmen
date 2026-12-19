<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Hanya membuat akun admin. Jalankan sendiri: php artisan db:seed --class=AdminSeeder */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rekrutmen.test'],
            ['name' => 'Admin Rekrutmen', 'password' => Hash::make('password')]
        );
    }
}
