<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();

            $table->string('judul', 200);
            $table->string('isbn', 30)->nullable()->unique();
            $table->year('tahun_terbit')->nullable();

            $table->foreignId('pengarang_id')
                ->constrained('pengarangs')
                ->cascadeOnDelete();

            $table->foreignId('kategori_id')
                ->constrained('kategoris')
                ->restrictOnDelete();

            $table->text('deskripsi')->nullable();
            $table->string('cover')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};