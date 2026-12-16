<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pelamar_id')->constrained('pelamars')->cascadeOnDelete();
            $t->string('jenis', 30);
            $t->string('file_path');
            $t->string('nama_asli');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};
