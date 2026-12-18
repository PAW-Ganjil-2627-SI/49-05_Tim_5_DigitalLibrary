<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Perpustakaan Digital</title>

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

            <div class="mb-4">
                <h2 class="fw-bold">Tambah Buku</h2>
                <p class="text-muted">
                    Masukkan informasi buku yang akan ditambahkan ke katalog perpustakaan.
                </p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Data belum berhasil disimpan.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('buku.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Judul Buku <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="judul" class="form-control"
                                value="{{ old('judul') }}"
                                placeholder="Masukkan judul buku"
                                maxlength="200" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">ISBN</label>
                            <input type="text" name="isbn" class="form-control"
                                value="{{ old('isbn') }}"
                                placeholder="Masukkan nomor ISBN">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control"
                                value="{{ old('tahun_terbit') }}"
                                placeholder="Contoh: 2024"
                                min="1000" max="{{ date('Y') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pengarang *</label>
                            <select name="pengarang_id" class="form-select" required>
                                <option value="">-- Pilih Pengarang --</option>
                                @foreach($pengarangs as $pengarang)
                                    <option value="{{ $pengarang->id }}"
                                        {{ old('pengarang_id') == $pengarang->id ? 'selected' : '' }}>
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
                                        {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi Buku</label>
                            <textarea name="deskripsi" class="form-control" rows="4"
                                placeholder="Masukkan deskripsi singkat buku">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">URL Cover Buku</label>
                            <input type="text" name="cover" class="form-control"
                                value="{{ old('cover') }}"
                                placeholder="Masukkan URL gambar cover buku">
                            <small class="text-muted">
                                Masukkan alamat gambar cover jika tersedia.
                            </small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Buku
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