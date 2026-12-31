@include('partials.tema')
@php
    $ikon = [
        'pesan'   => '<path d="M4 5h16v11H9l-5 4z"/>',
        'daftar'  => '<path d="M9 6h11M9 12h11M9 18h11M4 6h1M4 12h1M4 18h1"/>',
        'rumah'   => '<path d="M3 11l9-8 9 8M5 10v10h14V10"/>',
        'buku'    => '<path d="M4 4h6a2 2 0 012 2v14a3 3 0 00-3-2H4zM20 4h-6a2 2 0 00-2 2v14a3 3 0 013-2h5z"/>',
        'cari'    => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-5-5"/>',
        'kartu'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16c1-2 5-2 6 0M15 10h3M15 14h3"/>',
        'gedung'  => '<path d="M4 21V5l8-2v18M12 8l8 2v11M2 21h20M7 8h2M7 12h2M7 16h2"/>',
        'kursi'   => '<path d="M6 12V4h12v8M4 12h16v4H4zM6 16v5M18 16v5"/>',
    ];
    $user = auth()->user();
    $menu = [['home', 'home', 'rumah', 'Beranda']];
    if ($user) {
        $menu[] = ['books.index', 'books.*', 'buku', 'Katalog Buku'];
        $menu[] = ['buku.cari', 'buku.cari', 'cari', 'Cari Buku'];
    }
    if ($user?->hasRole('admin', 'petugas')) {
        $menu[] = ['anggota.index', 'anggota.*', 'kartu', 'Anggota & Kartu'];
        }
    if ($user?->can('lihat-penerbit')) {
        $menu[] = ['penerbit.index', 'penerbit.*', 'gedung', 'Penerbit & Supplier'];
    }
    if ($user?->hasRole('anggota') && $user->nomor_kartu) {
        $menu[] = ['anggota.kartu-saya', 'anggota.*', 'kartu', 'Kartu Saya'];
    }
    $menu[] = ['area.index', 'area.*', 'kursi', 'Fasilitas & Area'];
    $menu[] = ['pengaduan.index', 'pengaduan.index', 'pesan', 'Buat Pengaduan'];
    if ($user?->can('akses-pengaduan')) {
        $menu[] = ['pengaduan.daftar', 'pengaduan.daftar', 'daftar', 'Daftar Aduan'];
    }
@endphp
<aside class="pd-nav">
    <a class="pd-brand" href="{{ route('home') }}">Digital Library<br>Telkom University</a>
    @foreach ($menu as [$tujuan, $aktif, $gambar, $label])
        <a href="{{ route($tujuan) }}" class="{{ request()->routeIs($aktif) ? 'on' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $ikon[$gambar] !!}</svg>
            {{ $label }}
        </a>
    @endforeach
    @auth
    <div class="pd-user">
        <strong>{{ $user->username }}</strong>
        <small>{{ ucfirst($user->role) }}</small>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
    @else
    <div class="pd-user">
        <strong>Tamu</strong>
        <small>Belum login</small>
        <a href="{{ route('login') }}" class="on" style="justify-content:center">Login</a>
        <a href="{{ route('register') }}" style="justify-content:center">Daftar</a>
    </div>
    @endauth
</aside>
