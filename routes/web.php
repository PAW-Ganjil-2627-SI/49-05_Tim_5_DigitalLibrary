<?php

use App\Http\Controllers\PenerbitApiController;
use App\Http\Controllers\PenerbitController;
use App\Models\Penerbit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        /** @var User|null $user */
        $user = Auth::user();
        if ($user?->hasRole('suplier') || $user?->hasRole('supplier')) {
            return redirect()->route('supplier.index');
        }

        return redirect()->route('penerbit.index');
    }

    return back()->withErrors([
        'username' => 'Username atau password yang Anda masukkan salah.',
    ])->onlyInput('username');
})->name('login.process');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login')->with('success', 'Anda berhasil logout.');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/supplier', function () {
        $penerbit = new Penerbit();
        $mitra = Penerbit::orderByDesc($penerbit->getKeyName())->first();

        return view('supplier.index', compact('mitra'));
    })->can('access-supplier')->name('supplier.index');

    Route::get('/', [PenerbitController::class, 'index'])->can('manage-penerbit')->name('penerbit.index');
    Route::get('/penerbit/create', [PenerbitController::class, 'create'])->can('manage-penerbit')->name('penerbit.create');
    Route::post('/penerbit', [PenerbitController::class, 'store'])->can('manage-penerbit')->name('penerbit.store');

    Route::get('/penerbit/{penerbit}/edit', [PenerbitController::class, 'edit'])->name('penerbit.edit')->can('update', 'penerbit');
    Route::put('/penerbit/{penerbit}', [PenerbitController::class, 'update'])->name('penerbit.update')->can('update', 'penerbit');
    Route::delete('/penerbit/{penerbit}', [PenerbitController::class, 'destroy'])->name('penerbit.destroy')->can('delete', 'penerbit');
});

Route::get('/penerbit/referensi', [PenerbitApiController::class, 'index'])->name('penerbit.referensi');

Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return 'DB berhasil connect!';
    } catch (\Exception $e) {
        return 'DB gagal connect: ' . $e->getMessage();
    }
})->withoutMiddleware('web');

Route::get('/api/penerbit', function () {
    return Penerbit::all();
});

Route::get('/api/referensi', function () {
    return response()->json([
        ['id' => 1, 'judul' => 'Laskar Pelangi', 'penerbit' => 'Bentang Pustaka'],
        ['id' => 2, 'judul' => 'Bumi Manusia', 'penerbit' => 'Hasta Mitra'],
    ]);
});
