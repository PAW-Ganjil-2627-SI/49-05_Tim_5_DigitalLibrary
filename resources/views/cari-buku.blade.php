@extends('layouts.katalog')

@section('title', 'Cari Buku')

@section('content')
<style>
    .cb-cover { position: relative; width: 70px; height: 100px; margin: 0 auto; border-radius: 6px; overflow: hidden; background: #1f6fa8; color: #fff; display: flex; align-items: center; justify-content: center; padding: 6px; font-size: 11px; line-height: 1.25; text-align: center; }
    .cb-cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .cb-tabel th, .cb-tabel td { text-align: center; vertical-align: middle; }
</style>

<header class="text-center mb-4">
    <h1>Cari Buku</h1>
    <p class="text-secondary mb-0">Temukan informasi buku dari Open Library.</p>
</header>

<form method="GET" action="{{ route('buku.cari') }}" class="d-flex gap-2 mx-auto mb-4" style="max-width: 640px;">
    <input type="text" name="q" value="{{ $kataKunci }}" class="form-control" placeholder="Judul atau penulis buku">
    <button type="submit" class="btn btn-primary px-4">Cari</button>
</form>

@if($error)
    <div class="alert alert-danger text-center">{{ $error }}</div>
@else
    <p class="text-center text-secondary">Menampilkan {{ count($buku) }} dari {{ number_format($jumlah, 0, ',', '.') }} hasil untuk "<strong>{{ $kataKunci }}</strong>"</p>

    <section class="card card-body">
        <div class="table-responsive">
            <table class="table table-hover cb-tabel mb-0">
                <thead>
                    <tr>
                        <th style="width: 110px;">Sampul</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th style="width: 120px;">Tahun Terbit</th>
                        <th style="width: 110px;">Edisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($buku as $item)
                        @php
                            $sampul = isset($item['cover_i'])
                                ? "https://covers.openlibrary.org/b/id/{$item['cover_i']}-M.jpg"
                                : (isset($item['cover_edition_key']) ? "https://covers.openlibrary.org/b/olid/{$item['cover_edition_key']}-M.jpg?default=false" : null);
                        @endphp
                        <tr>
                            <td>
                                {{-- Kalau gambar tidak ada atau gagal dimuat, judulnya tampil sebagai sampul --}}
                                <div class="cb-cover">
                                    <span>{{ \Illuminate\Support\Str::limit($item['title'] ?? 'Buku', 30) }}</span>
                                    @if($sampul)
                                        <img src="{{ $sampul }}" alt="" loading="lazy" onerror="this.remove()">
                                    @endif
                                </div>
                            </td>
                            <td><a href="https://openlibrary.org{{ $item['key'] }}" target="_blank" rel="noopener">{{ $item['title'] ?? '-' }}</a></td>
                            <td>{{ implode(', ', array_slice($item['author_name'] ?? ['-'], 0, 3)) }}</td>
                            <td>{{ $item['first_publish_year'] ?? '-' }}</td>
                            <td>{{ $item['edition_count'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Buku tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endif
@endsection
