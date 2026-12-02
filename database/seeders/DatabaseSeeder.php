<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        User::updateOrCreate(
            ['username' => 'admin'], 
            [
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

       
        User::updateOrCreate(
            ['username' => 'supplier'], 
            [
                'password' => Hash::make('supplier123'),
                'role' => 'supplier',
            ]
        );
    }
}