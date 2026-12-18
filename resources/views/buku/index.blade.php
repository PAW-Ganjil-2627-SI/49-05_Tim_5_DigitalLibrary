@extends('layouts.app')

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Katalog Buku</h2>
        <p class="text-muted mb-0">
            Kelola koleksi buku perpustakaan digital.
        </p>
    </div>

    @if(auth()->user()->hasRole('admin'))
        <a href="{{ route('buku.create') }}" class="btn btn-primary">
            + Tambah Buku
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

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('buku.index') }}" method="GET">
            <div class="row g-3">

                <div class="col-md-6">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari judul, ISBN, atau pengarang..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-4">
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Kategori</option>

                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-dark">
                        Cari
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>ISBN</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($bukus as $index => $buku)
                        <tr>
                            <td>{{ $bukus->firstItem() + $index }}</td>

                            <td class="fw-semibold">
                                {{ $buku->judul }}
                            </td>

                            <td>{{ $buku->isbn ?? '-' }}</td>

                            <td>
                                {{ $buku->pengarang->nama_pengarang ?? '-' }}
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ $buku->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $buku->tahun_terbit ?? '-' }}</td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('buku.show', $buku->id) }}"
                                        class="btn btn-sm btn-info text-white">
                                        Detail
                                    </a>

                                    @if(auth()->user()->hasRole('admin'))
                                        <a href="{{ route('buku.edit', $buku->id) }}"
                                            class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('buku.destroy', $buku->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <h5 class="text-muted">Belum ada data buku</h5>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $bukus->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

@endsection