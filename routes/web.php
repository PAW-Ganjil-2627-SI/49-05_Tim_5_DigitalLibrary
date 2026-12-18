<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OpenLibraryController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PengarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AdminPeminjamanController;


/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('buku.index');
})->name('home');


/*
|--------------------------------------------------------------------------
| API Buku untuk Praktikum Deployment
|--------------------------------------------------------------------------
*/

Route::get('/api/buku', function () {
    return \App\Models\Buku::all();
});


/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');
});


Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Open Library
|--------------------------------------------------------------------------
*/

Route::get('/open-library', [OpenLibraryController::class, 'index'])
    ->name('open-library');


/*
|--------------------------------------------------------------------------
| Route untuk Pengguna yang Sudah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Katalog Buku
    Route::get('/buku', [BukuController::class, 'index'])
        ->name('buku.index');

    Route::get('/buku/{buku}', [BukuController::class, 'show'])
        ->name('buku.show');


    /*
    |--------------------------------------------------------------------------
    | Khusus Admin
    |--------------------------------------------------------------------------
    */

    Route::middleware('can:kelola-katalog')->group(function () {

        // CRUD Buku
        Route::get('/buku/create', [BukuController::class, 'create'])
            ->name('buku.create');

        Route::post('/buku', [BukuController::class, 'store'])
            ->name('buku.store');

        Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])
            ->name('buku.edit');

        Route::put('/buku/{buku}', [BukuController::class, 'update'])
            ->name('buku.update');

        Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])
            ->name('buku.destroy');

        // Pengarang dan Kategori
        Route::resource('pengarang', PengarangController::class);
        Route::resource('kategori', KategoriController::class);

        // Dashboard Admin
        Route::get('/admin/dashboard', function () {
            return redirect()->route('buku.index');
        })->name('admin.dashboard');

        // Kelola Peminjaman
        Route::get('/admin/peminjaman', [AdminPeminjamanController::class, 'index'])
            ->name('admin.peminjaman.index');

        Route::patch('/admin/peminjaman/{id}/setujui', [AdminPeminjamanController::class, 'setujui'])
            ->name('admin.peminjaman.setujui');

        Route::patch('/admin/peminjaman/{id}/tolak', [AdminPeminjamanController::class, 'tolak'])
            ->name('admin.peminjaman.tolak');

        Route::patch('/admin/peminjaman/{id}/konfirmasi-pengembalian', [AdminPeminjamanController::class, 'konfirmasiPengembalian'])
            ->name('admin.peminjaman.konfirmasi-pengembalian');
    });


    /*
    |--------------------------------------------------------------------------
    | Khusus Customer
    |--------------------------------------------------------------------------
    */

    Route::middleware('can:akses-customer')->group(function () {

        // Dashboard Customer
        Route::get('/customer/dashboard', function () {
            return redirect()->route('buku.index');
        })->name('customer.dashboard');

        // Peminjaman
        Route::get('/customer/peminjaman', [PeminjamanController::class, 'index'])
            ->name('customer.peminjaman.index');

        Route::get('/customer/peminjaman/create', [PeminjamanController::class, 'create'])
            ->name('customer.peminjaman.create');

        Route::post('/customer/peminjaman', [PeminjamanController::class, 'store'])
            ->name('customer.peminjaman.store');

        // Pengajuan Pengembalian
        Route::patch('/customer/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
            ->name('customer.peminjaman.kembalikan');

        // Riwayat Peminjaman
        Route::get('/customer/riwayat-peminjaman', [PeminjamanController::class, 'riwayat'])
            ->name('customer.peminjaman.riwayat');
    });

});