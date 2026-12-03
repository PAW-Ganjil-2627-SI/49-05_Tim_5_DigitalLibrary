<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OpenLibraryController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PenerbitApiController;


// ========================================
// HALAMAN UTAMA
// ========================================

Route::get('/', [PengaduanController::class, 'index'])
    ->name('home');

Route::post('/pengaduan', [PengaduanController::class, 'store'])
    ->name('pengaduan.store');


// ========================================
// LOGIN
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

});


// ========================================
// OPEN LIBRARY API
// ========================================

Route::get('/open-library', [OpenLibraryController::class, 'index'])
    ->name('open-library.index');


// ========================================
// FASILITAS & AREA + PRAKIRAAN CUACA BMKG
// ========================================

Route::get('/area', [AreaController::class, 'index'])
    ->name('area.index');

Route::get('/cuaca', [WeatherController::class, 'index'])
    ->name('cuaca.index');


// ========================================
// ROUTE YANG MEMERLUKAN LOGIN
// ========================================

Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ========================================
    // AKSES PENGADUAN
    // ========================================

    Route::middleware('can:akses-pengaduan')->group(function () {

        Route::get('/daftar-aduan', [PengaduanController::class, 'daftar'])
            ->name('pengaduan.daftar');

        Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'edit'])
            ->name('pengaduan.edit')
            ->can('update', 'pengaduan');

        Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])
            ->name('pengaduan.update')
            ->can('update', 'pengaduan');

        Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])
            ->name('pengaduan.destroy')
            ->can('delete', 'pengaduan');

    });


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

        Route::get('/admin/dashboard', function () {
            return 'Halaman khusus Admin';
        })->name('admin.dashboard');

    });


    // ========================================
    // DASHBOARD CUSTOMER
    // ========================================

    Route::middleware('can:akses-customer')->group(function () {

        Route::get('/customer/dashboard', function () {
            return 'Halaman khusus Customer';
        })->name('customer.dashboard');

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
Route::get('/penerbit/referensi', [PenerbitApiController::class, 'index'])->name('penerbit.referensi');