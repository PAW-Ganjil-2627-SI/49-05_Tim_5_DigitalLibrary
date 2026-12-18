<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Perpustakaan Digital')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #212529;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 25px 20px;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 1px solid #3b4147;
        }

        .sidebar-menu {
            flex: 1;
            padding: 15px 10px;
            overflow-y: auto;
        }

        .menu-title {
            font-size: 11px;
            color: #adb5bd;
            font-weight: bold;
            margin: 20px 10px 8px;
            letter-spacing: 1px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 15px;
            margin-bottom: 5px;
            color: #ced4da;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar-link:hover {
            background-color: #343a40;
            color: white;
        }

        .sidebar-link.active {
            background-color: #0d6efd;
            color: white;
        }

        .sidebar-link i {
            font-size: 17px;
        }

        .sidebar-footer {
            padding: 15px;
            border-top: 1px solid #3b4147;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            padding: 25px;
        }

        .topbar {
            background-color: white;
            padding: 18px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 210px;
            }

            .main-content {
                margin-left: 210px;
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@auth

    {{-- SIDEBAR --}}
    <div class="sidebar">

        <div class="sidebar-brand">
            <i class="bi bi-book-half me-2"></i>
            Perpustakaan Digital
        </div>

        <div class="sidebar-menu">

            {{-- MENU UTAMA --}}
            <div class="menu-title">MENU UTAMA</div>

            @if(auth()->user()->hasRole('admin'))

                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

            @elseif(auth()->user()->hasRole('customer'))

                <a href="{{ route('customer.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

            @endif


            {{-- KATALOG --}}
            <div class="menu-title">KATALOG</div>

            <a href="{{ route('buku.index') }}"
               class="sidebar-link {{ request()->routeIs('buku.index', 'buku.show') ? 'active' : '' }}">
                <i class="bi bi-book"></i>
                Katalog Buku
            </a>

            <a href="{{ route('open-library') }}"
               class="sidebar-link {{ request()->routeIs('open-library') ? 'active' : '' }}">
                <i class="bi bi-globe"></i>
                Open Library
            </a>


            {{-- MENU ADMIN --}}
            @if(auth()->user()->hasRole('admin'))

                <div class="menu-title">MASTER DATA</div>

                <a href="{{ route('pengarang.index') }}"
                   class="sidebar-link {{ request()->routeIs('pengarang.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill"></i>
                    Pengarang
                </a>

                <a href="{{ route('kategori.index') }}"
                   class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    Kategori
                </a>


                <div class="menu-title">MANAJEMEN TRANSAKSI</div>

                <a href="{{ route('admin.peminjaman.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-check"></i>
                    Kelola Peminjaman
                </a>

            @endif


            {{-- MENU CUSTOMER --}}
            @if(auth()->user()->hasRole('customer'))

                <div class="menu-title">TRANSAKSI</div>

                <a href="{{ route('customer.peminjaman.index') }}"
                   class="sidebar-link {{ request()->routeIs('customer.peminjaman.index') ? 'active' : '' }}">
                    <i class="bi bi-journal-bookmark"></i>
                    Peminjaman Saya
                </a>

                <a href="{{ route('customer.peminjaman.create') }}"
                   class="sidebar-link {{ request()->routeIs('customer.peminjaman.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i>
                    Ajukan Peminjaman
                </a>

                <a href="{{ route('customer.peminjaman.riwayat') }}"
                   class="sidebar-link {{ request()->routeIs('customer.peminjaman.riwayat') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    Riwayat Peminjaman
                </a>

            @endif

        </div>


        {{-- FOOTER SIDEBAR --}}
        <div class="sidebar-footer">

            <div class="mb-3">
                <div class="fw-semibold">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ auth()->user()->username }}
                </div>

                <small class="text-secondary">
                    {{ ucfirst(auth()->user()->role) }}
                </small>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>

    </div>


    {{-- KONTEN UTAMA --}}
    <main class="main-content">

        <div class="topbar">
            <h5 class="fw-bold mb-0">
                @yield('page-title', 'Dashboard')
            </h5>
        </div>

        @yield('content')

    </main>

@else

    {{-- HALAMAN LOGIN --}}
    <main class="container py-4">
        @yield('content')
    </main>

@endauth


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>