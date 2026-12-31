@extends('layouts.auth')

@section('title', 'Selamat Bertugas, Nada!')

@section('content')
    <section class="kartu w-100" style="max-width: 420px;">
        <h1>Login</h1>
        <p class="text-secondary">Masuk ke Perpustakaan Library.</p>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-utama w-100">Masuk</button>
        </form>

        <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
    </section>
@endsection
