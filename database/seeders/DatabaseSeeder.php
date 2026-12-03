<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Provide accounts for both modules without resetting existing credentials.
       DB::transaction(function () {
            $accounts = [
                ['username' => 'nada', 'password' => 'nada123', 'role' => 'admin'],
                ['username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
                ['username' => 'petugas', 'password' => 'petugas123', 'role' => 'petugas'],
                ['username' => 'customer', 'password' => 'customer123', 'role' => 'customer'],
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
        });
    }
}
