<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wawancaras', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lamaran_id')->constrained('lamarans')->cascadeOnDelete();
            $t->date('tanggal');
            $t->time('jam');
            $t->string('tempat', 150);
            $t->string('pewawancara', 100);
            $t->text('catatan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wawancaras');
    }
};
