@extends('layouts.app')

@section('title', 'Data Pengarang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Data Pengarang</h2>
        <p class="text-muted mb-0">Kelola data pengarang buku.</p>
    </div>

    @if(auth()->user()->hasRole('admin'))
        <a href="{{ route('pengarang.create') }}" class="btn btn-primary">
            + Tambah Pengarang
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
                        <th>Nama Pengarang</th>
                        <th>Jumlah Buku</th>

                        @if(auth()->user()->hasRole('admin'))
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($pengarangs as $index => $pengarang)
                        <tr>
                            <td>{{ $pengarangs->firstItem() + $index }}</td>

                            <td>{{ $pengarang->nama_pengarang }}</td>

                            <td>{{ $pengarang->bukus_count }} buku</td>

                            @if(auth()->user()->hasRole('admin'))
                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('pengarang.edit', $pengarang->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('pengarang.destroy', $pengarang->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengarang ini?')">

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
                            <td colspan="{{ auth()->user()->hasRole('admin') ? 4 : 3 }}"
                                class="text-center py-4 text-muted">
                                Belum ada data pengarang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $pengarangs->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

@endsection