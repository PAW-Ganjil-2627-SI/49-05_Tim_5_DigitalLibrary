<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], [
            'password' => Hash::make('Admin123!'),
            'role'     => 'admin',
        ]);

        User::updateOrCreate(['username' => 'user'], [
            'password' => Hash::make('User123!'),
            'role'     => 'user',
        ]);
    }
}