<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Digital Library</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <aside class="sidebar">
        <header>
            <h2>Digital Library</h2>
            <p>Modul Katalog &amp; Buku</p>
        </header>
        <nav aria-label="Menu utama">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('books.index')])
                       href="{{ route('books.index') }}">Daftar Buku</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('cari-buku')])
                       href="{{ route('cari-buku') }}">Cari Buku</a>
                </li>
                @if (auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('books.create')])
                           href="{{ route('books.create') }}">Tambah Buku</a>
                    </li>
                @endif
                @can('lihat-pengguna')
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('users.index')])
                           href="{{ route('users.index') }}">Data Pengguna</a>
                    </li>
                @endcan
            </ul>
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <p class="mb-2">Masuk sebagai <strong>{{ auth()->user()->username }}</strong></p>
            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Logout</button>
        </form>
    </aside>

    <div class="konten">
        <main>
            @yield('content')
        </main>
        <footer>
            <p>&copy; 2026 Digital Library</p>
        </footer>
    </div>
</body>
</html>