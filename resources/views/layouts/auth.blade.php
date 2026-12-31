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
    <div class="konten">
        <main class="d-flex flex-column justify-content-center align-items-center">
            @yield('content')
        </main>
        <footer>
            <p>&copy; 2026 Digital Library</p>
        </footer>
    </div>
</body>
</html>
