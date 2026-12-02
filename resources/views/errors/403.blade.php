<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | Perpustakaan Digital</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            max-width: 450px;
            width: 90%;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            font-size: 72px;
            color: #e74c3c;
            margin: 0 0 10px 0;
            font-weight: bold;
        }
        h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 22px;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px 15px;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            margin-bottom: 25px;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-kembali {
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            transition: background-color 0.2s;
        }
        .btn-kembali:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>404</h1>
    <h3>Halaman Tidak Ditemukan</h3>

    <div class="error-message">
        {{ $exception->getMessage() ?: 'URL atau halaman yang Anda tuju tidak ditemukan.' }}
    </div>

    <a href="{{ url('/') }}" class="btn-kembali">← Kembali ke Beranda</a>
</div>

</body>
</html>