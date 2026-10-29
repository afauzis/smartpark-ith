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
        User::create([
            'name' => 'Admin Syafiq',
            'email' => 'admin@ith.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Akun Mahasiswa / Dosen
        User::create([
            'name' => 'Mahasiswa ITH',
            'email' => 'mahasiswa@ith.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa_dosen',
        ]);
    }
}