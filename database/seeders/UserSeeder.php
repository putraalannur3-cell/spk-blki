<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::create([
            'name' => 'Admin BLKI',
            'email' => 'admin@blkibontang.com',
            'password' => Hash::make('admin123') // Password: admin123
        ]);

        // Membuat akun Pimpinan
        User::create([
            'name' => 'Pimpinan BLKI',
            'email' => 'pimpinan@blkibontang.com',
            'password' => Hash::make('pimpinan123') // Password: pimpinan123
        ]);
    }
}