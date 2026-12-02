<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OpenLibraryController;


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

        // DAFTAR ADUAN
        Route::get('/daftar-aduan', [PengaduanController::class, 'daftar'])
            ->name('pengaduan.daftar');


        // EDIT PENGADUAN
        Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'edit'])
            ->name('pengaduan.edit')
            ->can('update', 'pengaduan');


        // UPDATE PENGADUAN
        Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])
            ->name('pengaduan.update')
            ->can('update', 'pengaduan');


        // DELETE PENGADUAN
        Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])
            ->name('pengaduan.destroy')
            ->can('delete', 'pengaduan');

    });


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