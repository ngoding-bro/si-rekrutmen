<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('posisi_id')->constrained('posisis')->cascadeOnDelete();
            $t->string('judul', 150);
            $t->text('deskripsi')->nullable();
            $t->string('lokasi', 100)->default('Surabaya');
            $t->string('tipe', 20)->default('Penuh Waktu');
            $t->string('gaji', 50)->nullable();
            $t->text('persyaratan')->nullable();
            $t->unsignedInteger('kuota')->default(1);
            $t->string('status', 10)->default('buka');
            $t->date('tanggal_buka');
            $t->date('tanggal_tutup');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongans');
    }
};
