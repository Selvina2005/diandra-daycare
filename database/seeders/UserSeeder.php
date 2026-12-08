<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'id_google' => null,
                'nama_lengkap' => 'Admin',
                'no_telpon' => '081234567890',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Akun Orang Tua
        User::updateOrCreate(
            ['email' => 'orangtua@gmail.com'],
            [
                'id_google' => null,
                'nama_lengkap' => 'Orang Tua',
                'no_telpon' => '081234567891',
                'password' => Hash::make('orangtua123'),
                'role' => 'orang_tua',
            ]
        );
    }
}