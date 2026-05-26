<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::create([
            'name' => 'Admin Catering',
            'email' => 'admin@catering.com',
            'password' => Hash::make('admin123'),
            'level' => 'admin',
        ]);

        // Owner default
        User::create([
            'name' => 'Owner Catering',
            'email' => 'owner@catering.com',
            'password' => Hash::make('owner123'),
            'level' => 'owner',
        ]);

        // Kurir default
        User::create([
            'name' => 'Kurir Catering',
            'email' => 'kurir@catering.com',
            'password' => Hash::make('kurir123'),
            'level' => 'kurir',
        ]);
    }
}
