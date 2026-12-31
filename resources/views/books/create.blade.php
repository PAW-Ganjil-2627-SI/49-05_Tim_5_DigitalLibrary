@extends('layouts.katalog')

@section('title', 'Tambah Buku')

@section('content')
    <header class="mb-4">
        <h1>Tambah Buku</h1>
        <p class="text-secondary">Isi formulir untuk menambahkan buku ke katalog.</p>
    </header>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="card card-body">
        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Buku</label>
                <input type="text" maxlength="255" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
            </div>
            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN</label>
                <input type="text" maxlength="30" class="form-control" id="isbn" name="isbn" value="{{ old('isbn') }}" required>
            </div>
            <div class="mb-3">
                <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                <input type="number" min="1901" max="2155" class="form-control" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" required>
            </div>
            <div class="mb-3">
                <label for="pengarang" class="form-label">Pengarang</label>
                <input type="text" maxlength="150" class="form-control" id="pengarang" name="pengarang" value="{{ old('pengarang') }}" required>
            </div>
            <div class="mb-4">
                <label for="kategori" class="form-label">Kategori Literatur</label>
                <select class="form-select" id="kategori" name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('kategori') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </section>
@endsection
