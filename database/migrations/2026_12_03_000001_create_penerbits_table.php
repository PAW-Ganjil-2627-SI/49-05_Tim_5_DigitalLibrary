<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penerbit', function (Blueprint $table) {
            $table->id('id_penerbit');
            $table->string('nama_penerbit');
            $table->string('wilayah_asal')->nullable();
            $table->string('nama_sales')->nullable();
            $table->string('telepon_sales')->nullable();
            $table->string('email_sales')->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerbit');
    }
};
