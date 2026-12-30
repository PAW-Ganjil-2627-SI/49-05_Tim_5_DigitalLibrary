@extends('layouts.app')

@section('title', 'Cari Buku')

@section('content')
    <header class="mb-4">
        <h1>Cari Buku</h1>
        <p class="text-secondary">Cari referensi buku dari Open Library.</p>
    </header>

    <section class="kartu">
        <form method="GET" action="{{ route('cari-buku') }}" class="d-flex gap-2 mb-3">
            <input type="text" name="q" value="{{ $kataKunci }}" class="form-control">
            <button type="submit" class="btn btn-utama">Cari</button>
        </form>

        <p>Ditemukan {{ $total }} hasil</p>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>Judul</th><th>Pengarang</th><th>Tahun Terbit</th></tr>
                </thead>
                <tbody>
                    @foreach ($daftarBuku as $buku)
                        <tr>
                            <td>{{ $buku['title'] ?? '-' }}</td>
                            <td>{{ implode(', ', $buku['author_name'] ?? ['-']) }}</td>
                            <td>{{ $buku['first_publish_year'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection