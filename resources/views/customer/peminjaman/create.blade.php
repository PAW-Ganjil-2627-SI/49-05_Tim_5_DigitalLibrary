@extends('layouts.app')

@section('page-title', 'Ajukan Peminjaman')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Ajukan Peminjaman Buku</h3>
        <p class="text-muted">Isi formulir berikut untuk mengajukan peminjaman buku.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('customer.peminjaman.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Buku</label>

                    <select name="buku_id" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>

                        @foreach($bukus as $buku)
                            <option value="{{ $buku->id }}"
                                {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                {{ $buku->judul }}
                            </option>
                        @endforeach
                    </select>

                    @error('buku_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Pinjam</label>

                    <input type="date"
                           name="tanggal_pinjam"
                           class="form-control"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                           required>

                    @error('tanggal_pinjam')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Jatuh Tempo</label>

                    <input type="date"
                           name="tanggal_jatuh_tempo"
                           class="form-control"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           value="{{ old('tanggal_jatuh_tempo') }}"
                           required>

                    @error('tanggal_jatuh_tempo')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Catatan (Opsional)</label>

                    <textarea name="catatan"
                              class="form-control"
                              rows="3"
                              placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Kirim Pengajuan
                    </button>

                    <a href="{{ route('customer.peminjaman.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection