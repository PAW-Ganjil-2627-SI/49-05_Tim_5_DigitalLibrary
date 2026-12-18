<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('pengaduan');
    }

    public function down(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 50);
            $table->string('kategori');
            $table->string('status')->default('Pending');
            $table->string('deskripsi', 200);
            $table->timestamps();
        });
    }
};