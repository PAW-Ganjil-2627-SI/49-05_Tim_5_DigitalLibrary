@extends('layouts.auth')

@section('title', 'Akses Ditolak')

@section('content')
    <section class="kartu w-100 text-center" style="max-width: 420px;">
        <h1 class="display-4">403</h1>
        <p class="text-secondary">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses.' }}</p>
        <a href="{{ route('books.index') }}" class="btn btn-utama">Kembali ke Daftar Buku</a>
    </section>
@endsection
