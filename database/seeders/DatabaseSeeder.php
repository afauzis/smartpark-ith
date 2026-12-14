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
        $admin = User::updateOrCreate(
            ['email' => 'admin@ith.ac.id'],
            [
                'name' => 'Admin Syafiq',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
        $admin->syncToFirebaseCloud('password123');

        $student = User::updateOrCreate(
            ['email' => 'mahasiswa@ith.ac.id'],
            [
                'name' => 'Mahasiswa ITH',
                'password' => Hash::make('password123'),
                'role' => 'dosen_mahasiswa',
                'vehicle_plate' => 'DB 3630 EN',
                'email_verified_at' => now(),
            ]
        );
        $student->syncToFirebaseCloud('password123');
    }
}
