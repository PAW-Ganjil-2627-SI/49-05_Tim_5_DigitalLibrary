
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Pengaduan;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OpenLibraryController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\WeatherController;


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
// OPEN LIBRARY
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
// PUBLIC API PENGADUAN
// ========================================

Route::get('/api/pengaduan', function () {

    $data = Pengaduan::select(
        'id',
        'kategori',
        'status'
    )->get();

    return response()->json([
        'status' => 'success',
        'message' => 'Data pengaduan berhasil diambil',
        'data' => $data
    ]);

});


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
