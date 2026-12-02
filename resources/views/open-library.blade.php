<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Open Library - Perpustakaan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h1 class="mb-3">Data Buku Open Library</h1>

        <p>
            Menampilkan buku dari API Open Library.
        </p>

        <div class="alert alert-info">
            Total buku ditemukan: {{ $total }}
        </div>

        <div class="row">

            @forelse ($books as $book)

                <div class="col-md-3 mb-4">

                    <div class="card h-100">

                        @if (!empty($book['cover_i']))
                            <img
                                src="https://covers.openlibrary.org/b/id/{{ $book['cover_i'] }}-M.jpg"
                                class="card-img-top"
                                alt="Cover Buku"
                                style="height: 250px; object-fit: contain;">
                        @else
                            <div class="text-center p-5">
                                Cover tidak tersedia
                            </div>
                        @endif

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $book['title'] ?? 'Judul tidak tersedia' }}
                            </h5>

                            <p class="card-text">

                                <strong>Penulis:</strong>

                                {{ implode(', ', $book['author_name'] ?? ['Tidak diketahui']) }}

                            </p>

                            <p class="card-text">

                                <strong>Tahun Terbit:</strong>

                                {{ $book['first_publish_year'] ?? 'Tidak diketahui' }}

                            </p>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-warning">
                        Data buku tidak ditemukan.
                    </div>

                </div>

            @endforelse

        </div>

    </div>

</body>

</html>