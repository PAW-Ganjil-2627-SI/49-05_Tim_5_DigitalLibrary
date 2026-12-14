@extends('layouts.anggota')

@section('title', 'Cari Buku - Open Library')

@section('content')
<div class="custom-card-box">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Cari Buku (Open Library)</h1>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <form method="GET" action="{{ route('buku.cari') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="q" value="{{ $kataKunci }}" class="form-control" placeholder="Judul atau penulis buku">
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    @if($error)
        <div class="alert alert-danger">{{ $error }}</div>
    @else
        <p>Ditemukan <strong>{{ number_format($jumlah) }}</strong> buku untuk "<strong>{{ $kataKunci }}</strong>". Menampilkan {{ count($buku) }} teratas.</p>

        <table class="table table-bordered table-striped bg-white align-middle">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tahun Terbit Pertama</th>
                    <th>Jumlah Edisi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($buku as $item)
                    <tr>
                        <td style="width: 70px;">
                            @if(isset($item['cover_i']))
                                <img src="https://covers.openlibrary.org/b/id/{{ $item['cover_i'] }}-S.jpg" alt="Cover" height="60">
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="https://openlibrary.org{{ $item['key'] }}" target="_blank" rel="noopener">{{ $item['title'] ?? '-' }}</a>
                        </td>
                        <td>{{ implode(', ', $item['author_name'] ?? ['-']) }}</td>
                        <td>{{ $item['first_publish_year'] ?? '-' }}</td>
                        <td>{{ $item['edition_count'] ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Buku tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif
</div>
@endsection