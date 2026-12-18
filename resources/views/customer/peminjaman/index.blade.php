@extends('layouts.app')

@section('page-title', 'Peminjaman Saya')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Peminjaman Saya</h3>
            <p class="text-muted">Daftar buku yang kamu ajukan untuk dipinjam.</p>
        </div>

        <a href="{{ route('customer.peminjaman.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Ajukan Peminjaman
        </a>
    </div>

    {{-- NOTIFIKASI --}}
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
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Pengembalian</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($peminjamans as $peminjaman)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $peminjaman->buku->judul ?? 'Buku tidak ditemukan' }}
                            </td>

                            <td>
                                {{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $peminjaman->tanggal_jatuh_tempo->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $peminjaman->tanggal_kembali
                                    ? $peminjaman->tanggal_kembali->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($peminjaman->status == 'Menunggu Persetujuan')
                                    <span class="badge bg-warning text-dark">
                                        Menunggu Persetujuan
                                    </span>

                                @elseif($peminjaman->status == 'Dipinjam')
                                    <span class="badge bg-primary">
                                        Dipinjam
                                    </span>

                                @elseif($peminjaman->status == 'Menunggu Konfirmasi Pengembalian')
                                    <span class="badge bg-warning text-dark">
                                        Menunggu Konfirmasi Pengembalian
                                    </span>

                                @elseif($peminjaman->status == 'Dikembalikan')
                                    <span class="badge bg-success">
                                        Dikembalikan
                                    </span>

                                @elseif($peminjaman->status == 'Ditolak')
                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>

                                @else
                                    <span class="badge bg-secondary">
                                        {{ $peminjaman->status }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($peminjaman->status == 'Dipinjam')

                                    <form action="{{ route('customer.peminjaman.kembalikan', $peminjaman->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin mengajukan pengembalian buku ini?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bi bi-arrow-return-left me-1"></i>
                                            Ajukan Pengembalian
                                        </button>

                                    </form>

                                @elseif($peminjaman->status == 'Menunggu Konfirmasi Pengembalian')

                                    <span class="text-muted small">
                                        Menunggu Admin
                                    </span>

                                @else

                                    <span class="text-muted">-</span>

                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada pengajuan peminjaman buku.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection