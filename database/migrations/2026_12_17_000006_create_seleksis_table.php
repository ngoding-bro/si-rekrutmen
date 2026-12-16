<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seleksis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lamaran_id')->constrained('lamarans')->cascadeOnDelete();
            $t->string('tahap', 30);
            $t->unsignedTinyInteger('nilai')->nullable();
            $t->string('hasil', 20)->default('menunggu');
            $t->text('catatan')->nullable();
            $t->date('tanggal_seleksi')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seleksis');
    }
};
