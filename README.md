# Digital Library Telkom University

Website perpustakaan digital (Laravel 12): katalog buku, cari buku (Open Library), anggota & kartu, penerbit & supplier, fasilitas & area.

## Cara menjalankan

Butuh PHP 8.2+, Composer, dan Git.

    composer install
    copy .env.example .env      (Mac/Linux: cp .env.example .env)
    php artisan key:generate
    php artisan migrate --seed  (jawab "yes" kalau diminta membuat database)
    php artisan db:seed --class=DemoSeeder
    php artisan serve

Buka http://127.0.0.1:8000

## Akun demo (hanya lokal)

| Username | Password |
|---|---|
| admin | admin123 |
| petugas | petugas123 |
| customer | customer123 |
| pengguna | pengguna123 |
| jaky | jaky123 |
| nada | nada123 |
| timothy | timothy123 |
| rizki | rizki123 |

## Tes

    php artisan test
