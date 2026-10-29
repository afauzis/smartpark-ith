<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Welcome)
Route::get('/', function () {
    return view('welcome');
});

// Dashboard Utama (Bisa diakses oleh Mahasiswa/Dosen dan Admin yang sudah login)
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return view('dashboard'); // Menampilkan dashboard lengkap untuk Admin
    }
    return view('user.dashboard'); // Menampilkan dashboard ramah pengguna untuk Mahasiswa & Dosen
})->middleware(['auth', 'verified'])->name('dashboard');

// Halaman Khusus Kontrol Admin
Route::get('/admin/control', function () {
    // Ganti dengan view atau controller admin kamu nanti
    return view('admin.control'); 
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.control');

// Rute Bawaan Breeze untuk Edit Profil User
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';