@extends('layouts.app')

@section('title', 'Detail Buku')
@section('page-title', 'Detail Buku')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Detail Buku</h2>
    <p class="text-muted mb-0">
        Informasi lengkap koleksi buku perpustakaan.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="row g-4">

            {{-- COVER BUKU --}}
            <div class="col-md-4 text-center">

                @if($buku->cover)

                    <img src="{{ $buku->cover }}"
                         alt="Cover {{ $buku->judul }}"
                         class="img-fluid rounded shadow-sm"
                         style="max-height: 350px;">

                @else

                    <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                         style="height: 300px;">

                        <span class="text-muted">
                            Cover belum tersedia
                        </span>

                    </div>

                @endif

            </div>


            {{-- INFORMASI BUKU --}}
            <div class="col-md-8">

                <h3 class="fw-bold">
                    {{ $buku->judul }}
                </h3>

                <hr>

                <table class="table table-borderless">

                    <tr>
                        <th width="160">ISBN</th>
                        <td>{{ $buku->isbn ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tahun Terbit</th>
                        <td>{{ $buku->tahun_terbit ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Pengarang</th>
                        <td>
                            {{ $buku->pengarang->nama_pengarang ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Kategori</th>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $buku->kategori->nama_kategori ?? '-' }}
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Deskripsi</th>
                        <td>
                            {{ $buku->deskripsi ?? 'Belum ada deskripsi.' }}
                        </td>
                    </tr>

                </table>


                {{-- TOMBOL AKSI --}}
                <div class="mt-4 d-flex gap-2">

                    @if(auth()->user()->hasRole('admin'))

                        <a href="{{ route('buku.edit', $buku->id) }}"
                           class="btn btn-warning">
                            Edit Buku
                        </a>

                    @endif

                    <a href="{{ route('buku.index') }}"
                       class="btn btn-secondary">
                        Kembali ke Katalog
                    </a>

                </div>

            </div>

        </div>

    </div>
</div>

@endsection