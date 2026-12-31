<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tidak membuat ulang kalau tabel buku sudah ada
        if (Schema::hasTable('buku')) {
            return;
        }

        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('isbn', 30);
            $table->year('tahun_terbit');
            $table->string('pengarang', 150);
            $table->string('kategori', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
