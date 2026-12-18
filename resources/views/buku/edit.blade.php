<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Perpustakaan Digital
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('buku.index') }}">Katalog Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pengarang.index') }}">Pengarang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('open-library') }}">Open Library</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h2 class="fw-bold mb-2">Edit Buku</h2>
            <p class="text-muted mb-4">Perbarui informasi koleksi buku.</p>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Buku *</label>
                            <input type="text" name="judul" class="form-control"
                                value="{{ old('judul', $buku->judul) }}" maxlength="200" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">ISBN</label>
                            <input type="text" name="isbn" class="form-control"
                                value="{{ old('isbn', $buku->isbn) }}" maxlength="30">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control"
                                value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                                min="1000" max="{{ date('Y') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pengarang *</label>
                            <select name="pengarang_id" class="form-select" required>
                                <option value="">-- Pilih Pengarang --</option>
                                @foreach($pengarangs as $pengarang)
                                    <option value="{{ $pengarang->id }}"
                                        {{ old('pengarang_id', $buku->pengarang_id) == $pengarang->id ? 'selected' : '' }}>
                                        {{ $pengarang->nama_pengarang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori *</label>
                            <select name="kategori_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">URL Cover Buku</label>
                            <input type="text" name="cover" class="form-control"
                                value="{{ old('cover', $buku->cover) }}"
                                placeholder="Masukkan URL gambar cover">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>