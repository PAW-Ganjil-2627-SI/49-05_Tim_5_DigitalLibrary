<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CariBukuController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('books.index');
});

// Hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Lihat buku: semua yang login
    Route::get('/books', [BookController::class, 'index'])->name('books.index');

    // W11: cari buku lewat API Open Library
    Route::get('/cari-buku', [CariBukuController::class, 'index'])->name('cari-buku');

    // Tambah dan hapus: hanya admin (middleware)
    Route::middleware('role:admin')->group(function () {
        Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'store'])->name('books.store');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])
            ->can('delete', 'book')
            ->name('books.destroy');
    });

    // Edit: admin dan user (middleware), lalu dicek per buku (Policy)
    Route::middleware('role:admin,user')->group(function () {
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])
            ->can('update', 'book')
            ->name('books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])
            ->can('update', 'book')
            ->name('books.update');
    });

    // Data pengguna: dijaga Gate
    Route::get('/users', [UserController::class, 'index'])
        ->can('lihat-pengguna')
        ->name('users.index');
});