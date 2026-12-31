@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <section class="kotak">
        <div class="text-center mb-3">
            @include('partials.logo', ['lebar' => 90])
            <h1 class="h4 fw-bold mt-2">Daftar</h1>
            <p class="text-secondary mb-0">Digital Library Telkom University</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('register.proses') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                <div class="form-text">Minimal 8 karakter, ada huruf besar, huruf kecil, angka, dan simbol.</div>
            </div>
            <button type="submit" class="btn btn-utama w-100">Daftar</button>
        </form>

        <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </section>
@endsection
