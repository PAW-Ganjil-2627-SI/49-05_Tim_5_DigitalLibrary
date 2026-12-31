<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Area;
use App\Models\Book;
use App\Models\Penerbit;
use Illuminate\Database\Seeder;

// Data contoh (fiktif) untuk demo. Aman dijalankan berulang, tidak membuat data dobel.
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Algoritma untuk Pemula', '978-602-0000-05-9', 2023, 'Rina Maharani', 'Teknologi'],
            ['Basis Data Praktis', '978-602-0000-06-6', 2021, 'Dimas Saputra', 'Teknologi'],
            ['Hujan di Bulan Juli', '978-602-0000-07-3', 2022, 'Maya Lestari', 'Fiksi'],
            ['Mengenal Alam Semesta', '978-602-0000-08-0', 2020, 'Fajar Nugroho', 'Sains'],
            ['Kebiasaan Belajar Efektif', '978-602-0000-09-7', 2024, 'Lina Kartika', 'Nonfiksi'],
        ] as [$judul, $isbn, $tahun, $pengarang, $kategori]) {
            Book::firstOrCreate(['isbn' => $isbn], ['judul' => $judul, 'tahun_terbit' => $tahun, 'pengarang' => $pengarang, 'kategori' => $kategori]);
        }

        foreach ([
            ['Pustaka Cendekia', 'Bandung', 'Jl. Melati No. 12, Bandung', 'Andi Wijaya', '0812-0000-1001', 'andi@pustakacendekia.example.com'],
            ['Nusantara Media', 'Jakarta', 'Jl. Kenanga No. 8, Jakarta', 'Siti Rahma', '0812-0000-1002', 'siti@nusantaramedia.example.com'],
            ['Cahaya Ilmu Press', 'Yogyakarta', 'Jl. Anggrek No. 5, Yogyakarta', 'Budi Hartono', '0812-0000-1003', 'budi@cahayailmu.example.com'],
            ['Graha Literasi', 'Surabaya', 'Jl. Flamboyan No. 21, Surabaya', 'Dewi Anggraini', '0812-0000-1004', 'dewi@grahaliterasi.example.com'],
            ['Sumber Aksara Distribusi', 'Semarang', 'Jl. Cempaka No. 3, Semarang', 'Rudi Setiawan', '0812-0000-1005', 'rudi@sumberaksara.example.com'],
        ] as [$nama, $wilayah, $alamat, $sales, $telepon, $email]) {
            Penerbit::firstOrCreate(['nama_penerbit' => $nama], ['wilayah_asal' => $wilayah, 'alamat' => $alamat, 'nama_sales' => $sales, 'telepon_sales' => $telepon, 'email_sales' => $email]);
        }

        foreach ([
            ['Meja Baca A1', 1, true, true, 'tersedia'],
            ['Meja Baca A2', 1, true, false, 'tidak tersedia'],
            ['Bilik Baca B1', 2, true, true, 'tersedia'],
            ['Bilik Baca B2', 2, false, true, 'tersedia'],
            ['Ruang Diskusi C1', 3, true, true, 'tidak tersedia'],
            ['Area Lesehan C2', 3, false, false, 'tersedia'],
        ] as [$nama, $lantai, $colokan, $wifi, $status]) {
            Area::firstOrCreate(['nama_area' => $nama], ['nomor_lantai' => $lantai, 'ada_stopkontak' => $colokan, 'ada_wifi' => $wifi, 'ketersediaan_area' => $status]);
        }

        foreach ([
            ['2301010101', 'Alya Putri', 'Mahasiswa', 'Aktif'],
            ['2301010102', 'Bagas Pratama', 'Mahasiswa', 'Belum Dicetak'],
            ['DSN-0001', 'Ratna Dewi', 'Dosen', 'Aktif'],
            ['UMM-0001', 'Hendra Kurnia', 'Umum', 'Nonaktif'],
        ] as $i => [$kartu, $nama, $tipe, $status]) {
            Anggota::firstOrCreate(['nomor_kartu' => $kartu], [
                'nama_anggota' => $nama,
                'email' => 'anggota'.($i + 1).'@example.com',
                'no_hp' => '0813-0000-200'.($i + 1),
                'alamat' => 'Jl. Telekomunikasi, Bandung',
                'tipe_keanggotaan' => $tipe,
                'status_id_card' => $status,
                'tanggal_daftar' => now()->toDateString(),
                'masa_berlaku' => now()->addYears(4)->toDateString(),
            ]);
        }
    }
}
