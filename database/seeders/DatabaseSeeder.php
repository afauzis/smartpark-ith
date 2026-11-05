<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Admin Syafiq',
            'email' => 'admin@ith.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Buat Akun Mahasiswa / Dosen
        User::create([
            'name' => 'Mahasiswa ITH',
            'email' => 'mahasiswa@ith.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa_dosen',
        ]);
    }
}