@extends('layouts.app')

@section('page-title', 'Pengajuan Peminjaman')

@section('content')

<div class="container-fluid">

    {{-- Header Halaman --}}
    <div class="mb-4">
        <h3 class="fw-bold">Pengajuan Peminjaman</h3>
        <p class="text-muted">
            Kelola pengajuan peminjaman dan pengembalian buku dari Customer.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabel Peminjaman --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Customer</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($peminjamans as $peminjaman)

                        <tr>
                            {{-- Nomor --}}
                            <td>{{ $loop->iteration }}</td>

                            {{-- Customer --}}
                            <td>
                                {{ $peminjaman->user->username ?? '-' }}
                            </td>

                            {{-- Judul Buku --}}
                            <td>
                                {{ $peminjaman->buku->judul ?? '-' }}
                            </td>

                            {{-- Tanggal Pinjam --}}
                            <td>
                                {{ $peminjaman->tanggal_pinjam
                                    ? $peminjaman->tanggal_pinjam->format('d-m-Y')
                                    : '-' }}
                            </td>

                            {{-- Jatuh Tempo --}}
                            <td>
                                {{ $peminjaman->tanggal_jatuh_tempo
                                    ? $peminjaman->tanggal_jatuh_tempo->format('d-m-Y')
                                    : '-' }}
                            </td>

                            {{-- Tanggal Kembali --}}
                            <td>
                                {{ $peminjaman->tanggal_kembali
                                    ? $peminjaman->tanggal_kembali->format('d-m-Y')
                                    : '-' }}
                            </td>

                            {{-- Status --}}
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

                            {{-- Aksi --}}
                            <td>
                                @if($peminjaman->status == 'Menunggu Persetujuan')

                                    <div class="d-flex gap-2">

                                        {{-- Setujui --}}
                                        <form action="{{ route('admin.peminjaman.setujui', $peminjaman->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-success btn-sm">
                                                Setujui
                                            </button>
                                        </form>

                                        {{-- Tolak --}}
                                        <form action="{{ route('admin.peminjaman.tolak', $peminjaman->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Tolak
                                            </button>
                                        </form>

                                    </div>

                                @elseif($peminjaman->status == 'Menunggu Konfirmasi Pengembalian')

                                    {{-- Konfirmasi Pengembalian --}}
                                    <form action="{{ route('admin.peminjaman.konfirmasi-pengembalian', $peminjaman->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Konfirmasi bahwa buku sudah dikembalikan?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-primary btn-sm">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Konfirmasi Pengembalian
                                        </button>
                                    </form>

                                @elseif($peminjaman->status == 'Dipinjam')

                                    <span class="text-muted small">
                                        Menunggu pengembalian Customer
                                    </span>

                                @else

                                    <span class="text-muted small">
                                        Selesai diproses
                                    </span>

                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada pengajuan peminjaman.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection