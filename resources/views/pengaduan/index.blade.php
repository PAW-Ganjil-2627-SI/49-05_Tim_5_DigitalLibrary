@extends('layouts.katalog')

@section('title', 'Buat Pengaduan')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-4">

                <div class="col-md-7">
                    <h1 class="fw-bold mb-3">
                        Perpustakaan Digital
                    </h1>

                    <p class="text-muted">
                        Perpustakaan Digital
                    </p>

                    <p class="mb-4">
                        Perpustakaan Digital menyediakan layanan untuk memudahkan pengguna mencari, melihat, dan
                        mengakses berbagai koleksi buku secara online.
                        Melalui sistem ini, pengguna dapat menemukan informasi buku dengan lebih cepat dan praktis.
                    </p>

                    <a href="#form-pengaduan" class="btn btn-primary px-4 py-2">
                        Buat Pengaduan
                    </a>
                </div>

                <div class="col-md-5 text-center">
                    <img src="{{ asset('assets/Perpus.png') }}" alt="Perpustakaan Digital" class="img-fluid rounded"
                        style="max-height: 300px;">
                </div>

            </div>
        </div>
    </section>

    @include('pengaduan.form')
@endsection
