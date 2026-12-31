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
                ['username' => 'nada', 'password' => 'nada123', 'role' => 'admin'],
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

            Anggota::firstOrCreate(
                ['nomor_kartu' => '2301010002'],
                [
                    'nama_anggota' => 'AZ ZAKY MUHARRAM',
                    'tipe_keanggotaan' => 'Mahasiswa',
                    'status_id_card' => 'Belum Dicetak',
                    'tanggal_daftar' => now()->toDateString(),
                    'masa_berlaku' => now()->addYears(4)->toDateString(),
                ]
            );

            User::firstOrCreate(
                ['username' => 'jaky'],
                ['password' => 'anggota123', 'role' => 'anggota', 'nomor_kartu' => '2301010002']
            );
        });
    }
}
