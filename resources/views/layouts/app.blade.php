<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Fasilitas & Area') | Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/area.css') }}">
</head>

<body>
    <nav><a href="{{ route('home') }}">Perpustakaan Digital</a>
        <div>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('area.index') }}">Fasilitas &amp; Area</a>
            <a href="{{ route('cuaca.index') }}">Prakiraan Cuaca</a>
            <a href="{{ route('open-library.index') }}">Open Library</a>
            <a href="{{ route('anggota.index') }}">Anggota</a>
            @auth
                <span>{{ auth()->user()->username }} ({{ ucfirst(auth()->user()->role) }})</span>
                <form class="inline" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @endauth
        </div>
    </nav>
    <main>
        @if(session('success'))
        <p class="success" role="status">{{ session('success') }}</p>@endif
        @if($errors->any())
            <div class="error" role="alert">
                <ul>@foreach($errors->all() as $error)
                <li>{{ $error }}</li>@endforeach
                </ul>
        </div>@endif
        @yield('content')
    </main>
</body>

</html>