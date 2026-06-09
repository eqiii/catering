<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paket;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin
        User::create([
            'name' => 'Admin Catering',
            'email' => 'admin@catering.com',
            'password' => Hash::make('admin123'),
            'level' => 'admin',
        ]);

        // 2. Buat User Customer (untuk testing)
        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'password' => Hash::make('customer123'),
            'level' => 'cust',
        ]);

        // 3. Buat Data Pelanggan
        Pelanggan::create([
            'nama_pelanggan' => 'Test Customer',
            'email' => 'customer@test.com',
            'password' => Hash::make('customer123'),
            'tgl_lahir' => '2000-01-01',
            'telepon' => '08123456789',
            'alamat1' => 'Jl. Test No. 123',
            'alamat2' => 'Kelurahan Test',
            'alamat3' => 'Kota Test',
            'kartu_id' => null,
            'foto' => null,
        ]);

        // 4. Buat Data Paket Catering
        Paket::create([
            'nama_paket' => 'Paket Nasi Box Hemat',
            'jenis' => 'Box',
            'kategori' => 'Prasmanan',
            'jumlah_pax' => 50,
            'harga_paket' => 25000,
            'deskripsi' => 'Nasi putih, ayam goreng, sayur asem, sambal, lalapan, buah, air mineral',
            'foto1' => null,
            'foto2' => null,
            'foto3' => null,
        ]);

        Paket::create([
            'nama_paket' => 'Paket Prasmanan Standar',
            'jenis' => 'Prasmanan',
            'kategori' => 'Prasmanan',
            'jumlah_pax' => 100,
            'harga_paket' => 45000,
            'deskripsi' => 'Nasi putih, ayam bakar, ikan bakar, capcay, sop, buah, puding, teh/jus',
            'foto1' => null,
            'foto2' => null,
            'foto3' => null,
        ]);

        Paket::create([
            'nama_paket' => 'Paket Premium VIP',
            'jenis' => 'Prasmanan',
            'kategori' => 'Prasmanan',
            'jumlah_pax' => 200,
            'harga_paket' => 85000,
            'deskripsi' => 'Nasi putih, steak ayam, ikan salmon, udang goreng, sayuran premium, soup spesial, dessert, fruit platter, minuman',
            'foto1' => null,
            'foto2' => null,
            'foto3' => null,
        ]);
    }
}
