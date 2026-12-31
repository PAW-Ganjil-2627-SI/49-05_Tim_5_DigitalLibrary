@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
    <header class="mb-4">
        <h1>Daftar Buku</h1>
        <p class="text-secondary">Data katalog buku yang tersedia di perpustakaan.</p>
    </header>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <section class="kartu">
        @if (auth()->user()->hasRole('admin'))
            <a href="{{ route('books.create') }}" class="btn btn-utama mb-3">+ Tambah Buku</a>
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
                        <th scope="col">Aksi</th>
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
                            <td><span class="badge label-kategori">{{ $book->kategori }}</span></td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
