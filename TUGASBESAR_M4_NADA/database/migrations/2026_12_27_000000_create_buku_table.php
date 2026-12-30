<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jika tabel sudah ada, tidak dilakukan apa pun
        if (Schema::hasTable('buku')) {
            return;
        }

        Schema::create('buku', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('judul', 255);
            $table->string('isbn', 30);
            $table->year('tahun_terbit');
            $table->string('pengarang', 150);
            $table->string('kategori', 100);
        });
    }

    public function down(): void
    {
        // Sengaja kosong supaya rollback tidak menghapus data buku
    }
};