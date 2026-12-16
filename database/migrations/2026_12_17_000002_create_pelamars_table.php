<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelamars', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 100);
            $t->string('email')->unique();
            $t->string('telepon', 20);
            $t->date('tanggal_lahir')->nullable();
            $t->text('alamat')->nullable();
            $t->string('pendidikan', 20)->default('S1');
            $t->string('foto')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelamars');
    }
};
