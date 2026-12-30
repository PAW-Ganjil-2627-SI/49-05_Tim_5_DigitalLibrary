<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['Dasar-Dasar Pemrograman Web', '978-602-0000-01-1', 2022, 'Andi Pratama', 'Teknologi'],
            ['Senja di Kota Lama', '978-602-0000-02-8', 2020, 'Sari Wulandari', 'Fiksi'],
            ['Jejak Sejarah Nusantara', '978-602-0000-03-5', 2019, 'Budi Santoso', 'Sejarah'],
            ['Kamus Istilah Perpustakaan', '978-602-0000-04-2', 2018, 'Tim Pustaka', 'Referensi'],
        ];

        foreach ($daftar as [$judul, $isbn, $tahun, $pengarang, $kategori]) {
            Book::firstOrCreate(['isbn' => $isbn], [
                'judul' => $judul,
                'tahun_terbit' => $tahun,
                'pengarang' => $pengarang,
                'kategori' => $kategori,
            ]);
        }
    }
}
