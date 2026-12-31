@extends('layouts.katalog')

@section('title', 'Daftar Buku')

@section('content')
    <header class="mb-4">
        <h1>Daftar Buku</h1>
        <p class="text-secondary">Data katalog buku yang tersedia di perpustakaan.</p>
    </header>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <section class="card card-body">
        @if (auth()->user()?->hasRole('admin'))
            <a href="{{ route('books.create') }}" class="btn btn-primary mb-3 align-self-start">+ Tambah Buku</a>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Nomor</th>
                        <th scope="col">Judul Buku</th>
                        <th scope="col">ISBN</th>
                        <th scope="col">Tahun Terbit</th>
                        <th scope="col">Pengarang</th>
                        <th scope="col">Kategori Literatur</th>
                        @auth<th scope="col">Aksi</th>@endauth
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $book->judul }}</td>
                            <td class="text-nowrap">{{ $book->isbn }}</td>
                            <td>{{ $book->tahun_terbit }}</td>
                            <td>{{ $book->pengarang }}</td>
                            <td><span class="badge text-bg-info">{{ $book->kategori }}</span></td>
                            @auth
                            <td class="text-nowrap">
                                @can('update', $book)
                                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                @endcan

                                @can('delete', $book)
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                            @endauth
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->check() ? 7 : 6 }}" class="text-center text-secondary">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
