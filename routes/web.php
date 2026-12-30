<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PengaduanController;


// ========================================
// HALAMAN UTAMA
// ========================================

Route::view('/', 'beranda')->name('home');


// ========================================
// LOGIN
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.proses');

});


// ========================================
// FASILITAS & AREA
// ========================================

Route::get('/area', [AreaController::class, 'index'])
    ->name('area.index');



// ========================================
// ROUTE YANG MEMERLUKAN LOGIN
// ========================================

Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ========================================
    // KELOLA FASILITAS & AREA
    // ========================================

    Route::get('/area/tambah', [AreaController::class, 'create'])
        ->can('tambah-area')
        ->name('area.create');

    Route::post('/area', [AreaController::class, 'store'])
        ->can('tambah-area')
        ->name('area.store');

    Route::get('/area/{area}/edit', [AreaController::class, 'edit'])
        ->can('edit-area')
        ->name('area.edit');

    Route::put('/area/{area}', [AreaController::class, 'update'])
        ->can('edit-area')
        ->name('area.update');

    Route::delete('/area/{area}', [AreaController::class, 'destroy'])
        ->can('hapus-area')
        ->name('area.destroy');


    // ========================================
    // DASHBOARD ADMIN
    // ========================================

    Route::middleware('can:kelola-aduan')->group(function () {

        Route::redirect('/admin/dashboard', '/daftar-aduan')->name('admin.dashboard');

    });


    // ========================================
    // DASHBOARD CUSTOMER
    // ========================================

    Route::middleware('can:akses-customer')->group(function () {

        Route::redirect('/customer/dashboard', '/daftar-aduan')->name('customer.dashboard');

    });

});
// ==========================================
// MODUL PENERBIT (M. Rizki)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/penerbit', [PenerbitController::class, 'index'])->can('manage-penerbit')->name('penerbit.index');
    Route::get('/penerbit/create', [PenerbitController::class, 'create'])->can('manage-penerbit')->name('penerbit.create');
    Route::post('/penerbit', [PenerbitController::class, 'store'])->can('manage-penerbit')->name('penerbit.store');
    Route::get('/penerbit/{penerbit}/edit', [PenerbitController::class, 'edit'])->can('update', 'penerbit')->name('penerbit.edit');
    Route::put('/penerbit/{penerbit}', [PenerbitController::class, 'update'])->can('update', 'penerbit')->name('penerbit.update');
    Route::delete('/penerbit/{penerbit}', [PenerbitController::class, 'destroy'])->can('delete', 'penerbit')->name('penerbit.destroy');
});

// ==========================================
// MODUL ANGGOTA & KARTU (Jek)
// ==========================================
// Data anggota hanya untuk pengelola
Route::get('/anggota', [\App\Http\Controllers\AnggotaController::class, 'index'])
    ->middleware(['auth', 'role:admin,petugas'])
    ->name('anggota.index');

// Satu-satunya fitur API: Cari Buku (Open Library)
Route::get('/cari-buku', [\App\Http\Controllers\PencarianBukuController::class, 'index'])
    ->middleware('auth')
    ->name('buku.cari');

Route::middleware('auth')->group(function () {
    // Gate: khusus anggota yang punya kartu
    Route::get('/kartu-saya', [\App\Http\Controllers\AnggotaController::class, 'kartuSaya'])
        ->name('anggota.kartu-saya')
        ->can('kartu-saya');

    // Policy: admin (siapa pun) atau anggota (kartu sendiri)
    Route::get('/anggota/{anggota}/cetak', [\App\Http\Controllers\AnggotaController::class, 'cetak'])
        ->name('anggota.cetak')
        ->can('cetak', 'anggota');

    // Di dalam auth: dibatasi lagi berdasarkan peran
    Route::middleware('role:admin')->group(function () {
        // Gate
        Route::get('/anggota/tambah', [\App\Http\Controllers\AnggotaController::class, 'create'])
            ->name('anggota.create')
            ->can('kelola-anggota');
        Route::post('/anggota', [\App\Http\Controllers\AnggotaController::class, 'store'])
            ->name('anggota.store')
            ->can('kelola-anggota');

        // Policy
        Route::get('/anggota/{anggota}/edit', [\App\Http\Controllers\AnggotaController::class, 'edit'])
            ->name('anggota.edit')
            ->can('update', 'anggota');
        Route::put('/anggota/{anggota}', [\App\Http\Controllers\AnggotaController::class, 'update'])
            ->name('anggota.update')
            ->can('update', 'anggota');
        Route::delete('/anggota/{anggota}', [\App\Http\Controllers\AnggotaController::class, 'destroy'])
            ->name('anggota.destroy')
            ->can('delete', 'anggota');
    });
});

// ==========================================
// MODUL KATALOG & BUKU (Nada)
// ==========================================
Route::middleware('auth')->group(function () {
    // Lihat katalog: semua yang login
    Route::get('/books', [\App\Http\Controllers\BookController::class, 'index'])->name('books.index');

    // Tambah dan hapus: hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/books/create', [\App\Http\Controllers\BookController::class, 'create'])->name('books.create');
        Route::post('/books', [\App\Http\Controllers\BookController::class, 'store'])->name('books.store');
        Route::delete('/books/{book}', [\App\Http\Controllers\BookController::class, 'destroy'])
            ->can('delete', 'book')
            ->name('books.destroy');
    });

    // Edit: admin dan petugas, dicek lagi per buku oleh BookPolicy
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/books/{book}/edit', [\App\Http\Controllers\BookController::class, 'edit'])
            ->can('update', 'book')
            ->name('books.edit');
        Route::put('/books/{book}', [\App\Http\Controllers\BookController::class, 'update'])
            ->can('update', 'book')
            ->name('books.update');
    });
});

// ==========================================
// MODUL PENGADUAN
// ==========================================
Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

Route::middleware(['auth', 'can:akses-pengaduan'])->group(function () {
    Route::get('/daftar-aduan', [PengaduanController::class, 'daftar'])->name('pengaduan.daftar');
    Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'edit'])->can('update', 'pengaduan')->name('pengaduan.edit');
    Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])->can('update', 'pengaduan')->name('pengaduan.update');
    Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])->can('delete', 'pengaduan')->name('pengaduan.destroy');
});
