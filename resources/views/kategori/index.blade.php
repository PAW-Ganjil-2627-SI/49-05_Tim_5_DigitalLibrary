@extends('layouts.app')

@section('title', 'Data Kategori')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Data Kategori</h2>
        <p class="text-muted mb-0">Kelola kategori koleksi buku.</p>
    </div>

    @if(auth()->user()->hasRole('admin'))
        <a href="{{ route('kategori.create') }}" class="btn btn-primary">
            + Tambah Kategori
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Buku</th>

                        @if(auth()->user()->hasRole('admin'))
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategoris as $index => $kategori)
                        <tr>
                            <td>{{ $kategoris->firstItem() + $index }}</td>

                            <td class="fw-semibold">
                                {{ $kategori->nama_kategori }}
                            </td>

                            <td>{{ $kategori->deskripsi ?? '-' }}</td>

                            <td>{{ $kategori->bukus_count }} buku</td>

                            @if(auth()->user()->hasRole('admin'))
                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('kategori.edit', $kategori->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('kategori.destroy', $kategori->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            @endif
                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole('admin') ? 5 : 4 }}"
                                class="text-center py-4 text-muted">
                                Belum ada data kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $kategoris->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

@endsection