<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamarans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pelamar_id')->constrained('pelamars')->cascadeOnDelete();
            $t->foreignId('lowongan_id')->constrained('lowongans')->cascadeOnDelete();
            $t->string('status', 30)->default('diproses');
            $t->date('tanggal_lamar');
            $t->unique(['pelamar_id', 'lowongan_id']);
            $t->softDeletes();   // kolom deleted_at untuk soft delete
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};
