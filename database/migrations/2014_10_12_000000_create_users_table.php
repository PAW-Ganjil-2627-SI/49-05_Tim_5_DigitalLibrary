<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel Users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->string('role', 20)->default('admin');
            $table->rememberToken();
            $table->timestamps();
        });

        // Tabel Sessions
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

      
        Schema::create('penerbit', function (Blueprint $table) {
            $table->id('id_penerbit');
            $table->string('nama_penerbit', 100);
            $table->string('wilayah_asal', 100)->nullable();
            $table->string('nama_sales', 100)->nullable();
            $table->string('telepon_sales', 20)->nullable();
            $table->string('email_sales', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerbit');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
