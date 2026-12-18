@extends('layouts.app')

@section('page-title', 'Riwayat Peminjaman')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Riwayat Peminjaman</h3>
        <p class="text-muted">
            Daftar peminjaman buku yang sudah selesai atau ditolak.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peminjamans as $peminjaman)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $peminjaman->buku->judul ?? 'Buku tidak ditemukan' }}
                            </td>

                            <td>
                                {{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $peminjaman->tanggal_kembali
                                    ? $peminjaman->tanggal_kembali->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($peminjaman->status == 'Dikembalikan')
                                    <span class="badge bg-success">
                                        Dikembalikan
                                    </span>
                                @elseif($peminjaman->status == 'Ditolak')
                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada riwayat peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('customer.peminjaman.index') }}"
           class="btn btn-secondary">
            Kembali ke Peminjaman
        </a>
    </div>

</div>

@endsection