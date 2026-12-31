<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Fasilitas & Area') | Digital Library Telkom University</title>
    <link rel="stylesheet" href="{{ asset('css/area.css') }}">
</head>

<body>
    @include('partials.navbar')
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