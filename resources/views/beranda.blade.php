@extends(auth()->check() ? 'layouts.katalog' : 'layouts.auth')

@section('title', 'Beranda')

@section('content')
    @guest
        <section class="kotak text-center">
            @include('partials.logo')
            <h1 class="h3 fw-bold mt-3 mb-4">Digital Library Telkom University</h1>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <a href="{{ route('login') }}" class="btn btn-utama w-100 mb-2">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">Daftar</a>
        </section>
    @else
        @php
            $keunggulan = [
                ['Baca Kapan Saja', 'Temukan bacaan yang kamu butuhkan dari mana pun, dengan nyaman.', '<path d="M4 5h6a2 2 0 012 2v12a3 3 0 00-3-2H4zM20 5h-6a2 2 0 00-2 2v12a3 3 0 013-2h5z"/>'],
                ['Pencarian Cepat', 'Cukup ketik judul, lalu informasi buku muncul dalam hitungan detik.', '<circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/>'],
                ['Tumbuh Bersama', 'Perpustakaan yang tertata membantu seluruh civitas belajar lebih baik.', '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-6 12-6 12 0M16 6a3 3 0 010 6M18 15c2 1 3 3 3 5"/>'],
            ];
        @endphp

        <div class="text-center py-5">
            <h1 class="text-uppercase" style="font-size:40px !important;">Welcome Digital Library</h1>
        </div>

        <div class="text-center border-top pt-5">
            <h2 class="fw-light" style="font-size:36px;">Membaca Semakin Mudah</h2>
            <p class="text-secondary mx-auto" style="max-width:560px;">Digital Library Telkom University hadir agar membaca dan belajar terasa lebih dekat, praktis, dan menyenangkan bagi semua.</p>

            <div class="row g-4 mt-3">
                @foreach ($keunggulan as [$judul, $isi, $gambar])
                    <div class="col-md-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:76px;height:76px;background:#f47b20;">
                            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $gambar !!}</svg>
                        </div>
                        <h3 class="h5">{{ $judul }}</h3>
                        <p class="text-secondary">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endguest
@endsection
