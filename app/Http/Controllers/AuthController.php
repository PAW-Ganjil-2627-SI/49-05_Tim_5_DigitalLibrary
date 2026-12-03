<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
    if (Auth::check()) {
            if (in_array(Auth::user()->role, ['admin', 'petugas'])) {
                return redirect()->route('area.index');
            }
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

       if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

          if (in_array($user->role, ['admin', 'petugas'])) {
                return redirect()
                    ->route('area.index')
                    ->with('success', 'Selamat datang, ' . $user->username . '!');
            }

            return redirect()
                ->route('home')
                ->with('success', 'Selamat datang, ' . $user->username . '!');
        }

        return back()
            ->withErrors([
                'username' => 'Username atau password salah.'
            ])
            ->onlyInput('username');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Anda berhasil logout.');
    }
}
