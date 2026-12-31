<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Anggota;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Modul Katalog & Buku (Nada)
        $this->call(BukuSeeder::class);

        // Akun demo tidak dibuat di server produksi
        if (app()->isProduction()) {
            return;
        }

        // Provide accounts for both modules without resetting existing credentials.
       DB::transaction(function () {
            $accounts = [
                ['username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
                ['username' => 'petugas', 'password' => 'petugas123', 'role' => 'petugas'],
                ['username' => 'customer', 'password' => 'customer123', 'role' => 'customer'],
                ['username' => 'supplier', 'password' => 'supplier123', 'role' => 'supplier'],
                ['username' => 'pengguna', 'password' => 'pengguna123', 'role' => 'pengguna'],
            ];

            foreach ($accounts as $account) {
                User::firstOrCreate(
                    ['username' => $account['username']],
                    [
                        'password' => $account['password'],
                        'role' => $account['role'],
                    ]
                );
            }

            // Akun anggota kelompok, masing-masing punya kartu
            $tim = [
                ['jaky', '2301010002', 'AZ ZAKY MUHARRAM'],
                ['nada', '2301010003', 'NADA NADIYA'],
                ['timothy', '2301010004', 'TIMOTHY WILBERT JACONIAS NARUA'],
                ['rizki', '2301010005', 'M. RIZKI RAMADHANI'],
            ];

            foreach ($tim as [$username, $kartu, $nama]) {
                Anggota::firstOrCreate(
                    ['nomor_kartu' => $kartu],
                    [
                        'nama_anggota' => $nama,
                        'tipe_keanggotaan' => 'Mahasiswa',
                        'status_id_card' => 'Aktif',
                        'tanggal_daftar' => now()->toDateString(),
                        'masa_berlaku' => now()->addYears(4)->toDateString(),
                    ]
                );

                User::firstOrCreate(
                    ['username' => $username],
                    ['password' => $username.'123', 'role' => 'anggota', 'nomor_kartu' => $kartu]
                );
            }
        });
    }
}
