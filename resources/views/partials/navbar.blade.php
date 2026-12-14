<style>
    body { background: #fff !important; }
    .pd-nav { background: #212529; padding: 12px 24px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; font: 16px/1.5 system-ui, "Segoe UI", sans-serif; }
    .pd-nav .pd-menu { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; }
    .pd-nav a { color: rgba(255,255,255,.6); text-decoration: none; font-weight: 400; }
    .pd-nav a.on, .pd-nav a:hover { color: #fff; }
    .pd-nav .pd-brand { color: #fff; font-weight: 700; font-size: 20px; }
    .pd-nav span { color: #fff; }
    .pd-nav form { margin: 0; }
    .pd-nav button { background: transparent; color: #fff; border: 1px solid #fff; border-radius: 6px; padding: 3px 10px; font: inherit; font-size: 14px; cursor: pointer; }
    @media print { .pd-nav { display: none; } }
</style>
<div class="pd-nav">
    <a class="pd-brand" href="{{ route('home') }}">Perpustakaan Digital</a>
    <div class="pd-menu">
        <a class="{{ request()->routeIs('home') ? 'on' : '' }}" href="{{ route('home') }}">Beranda</a>
        @can('akses-pengaduan')
        <a class="{{ request()->routeIs('pengaduan.*') ? 'on' : '' }}" href="{{ route('pengaduan.daftar') }}">Daftar Aduan</a>
        @endcan
        <a class="{{ request()->routeIs('area.*') ? 'on' : '' }}" href="{{ route('area.index') }}">Fasilitas &amp; Area</a>
        <a class="{{ request()->routeIs('cuaca.*') ? 'on' : '' }}" href="{{ route('cuaca.index') }}">Prakiraan Cuaca</a>
        <a class="{{ request()->routeIs('open-library.*') ? 'on' : '' }}" href="{{ route('open-library.index') }}">Open Library</a>
        @can('manage-penerbit')
        <a class="{{ request()->routeIs('penerbit.*') ? 'on' : '' }}" href="{{ route('penerbit.index') }}">Penerbit</a>
        @endcan
        <a class="{{ request()->routeIs('anggota.*') ? 'on' : '' }}" href="{{ route('anggota.index') }}">Anggota</a>
        @auth
            <span>{{ auth()->user()->username }} ({{ ucfirst(auth()->user()->role) }})</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</div>
