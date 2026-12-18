```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Open Library - Perpustakaan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .book-card {
            height: 100%;
            border: none;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .book-card:hover {
            transform: translateY(-5px);
        }

        .cover-container {
            height: 320px;
            padding: 15px;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .cover-container img {
            max-width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .card-body {
            padding: 20px;
        }

        .book-title {
            font-size: 18px;
            font-weight: bold;
            min-height: 50px;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #212529;
            color: white;
            padding: 25px 15px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin-top: 8px;
            color: #ced4da;
            text-decoration: none;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0d6efd;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

@auth
<aside class="sidebar">

    <h4 class="fw-bold mb-5">📚 Perpustakaan Digital</h4>

    <small class="text-secondary">MENU UTAMA</small>

    @if(auth()->user()->hasRole('admin'))
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
    @else
        <a href="{{ route('customer.dashboard') }}">🏠 Dashboard</a>
    @endif

    <a href="{{ route('buku.index') }}">📖 Katalog Buku</a>
    <a href="{{ route('pengarang.index') }}">✍️ Pengarang</a>
    <a href="{{ route('kategori.index') }}">📂 Kategori</a>
    <a href="{{ route('open-library') }}" class="active">🌐 Open Library</a>

    <div class="mt-5">
        <small>Login sebagai: <strong>{{ auth()->user()->username }}</strong></small>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger w-100 mt-3">Logout</button>
        </form>
    </div>

</aside>
@endauth

<main class="main-content">

    <div class="container-fluid">

        <h1 class="fw-bold mb-2">Data Buku Open Library</h1>

        <p class="text-muted mb-4">
            Jelajahi koleksi buku berdasarkan judul dan pengarang.
        </p>

        <div class="alert alert-info">
            Total buku ditemukan: {{ $total }}
        </div>

        <div class="row g-4">

            @forelse($books as $book)

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div class="card book-card">

                        <div class="cover-container">

                            @php
                                $coverUrl = !empty($book['custom_cover'])
                                    ? asset($book['custom_cover'])
                                    : (!empty($book['cover_i'])
                                        ? 'https://covers.openlibrary.org/b/id/'.$book['cover_i'].'-L.jpg'
                                        : '');
                            @endphp

                            @if($coverUrl)
                                <img
                                    src="{{ $coverUrl }}"
                                    alt="Cover {{ $book['title'] ?? 'Buku' }}"
                                    onerror="this.onerror=null; this.src='https://placehold.co/300x450/e9ecef/495057?text=Cover+Tidak+Tersedia';">
                            @else
                                <img
                                    src="https://placehold.co/300x450/e9ecef/495057?text=Cover+Tidak+Tersedia"
                                    alt="Cover tidak tersedia">
                            @endif

                        </div>

                        <div class="card-body">

                            <h5 class="book-title">
                                {{ $book['title'] ?? 'Judul tidak tersedia' }}
                            </h5>

                            <p class="mb-2">
                                <strong>Penulis:</strong><br>
                                {{ implode(', ', $book['author_name'] ?? ['Tidak diketahui']) }}
                            </p>

                            <p class="mb-0">
                                <strong>Tahun Terbit:</strong><br>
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

</main>

</body>
</html>