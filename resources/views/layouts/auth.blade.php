<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Digital Library Telkom University</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { background: #eef7fe; }
        .kotak { max-width: 440px; width: 100%; background: #fff; border-radius: 16px; padding: 32px; box-shadow: 0 8px 24px rgba(31,111,168,.15); }
        h1 { color: #1f6fa8; }
        .btn-utama { background: #1f6fa8; color: #fff; }
        .btn-utama:hover { background: #174a6e; color: #fff; }
    </style>
</head>
<body>
    <main class="min-vh-100 d-flex align-items-center justify-content-center p-3">
        @yield('content')
    </main>
</body>
</html>
