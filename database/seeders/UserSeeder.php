<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Siswa
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@siswa.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@siswa.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Ahmad Rifai',
            'email' => 'ahmad@siswa.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);
    }
}