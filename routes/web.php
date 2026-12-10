<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Welcome / Akses Guest Publik)
Route::get('/', function () {
    return view('welcome');
});

// Dashboard Utama (Dipisah berdasarkan Role)
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return view('admin.dashboard'); // Mengarahkan ke resources/views/admin/dashboard.blade.php
    }
    return view('user.dashboard'); // Mengarahkan ke resources/views/user/dashboard.blade.php
})->middleware(['auth', 'verified'])->name('dashboard');

// Halaman Khusus Kontrol Gerbang Admin
Route::get('/admin/control', function () {
    return view('admin.control'); 
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.control');

Route::post('/admin/parking-code', [DashboardController::class, 'parkingCode'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.parking-code');

Route::post('/admin/gate', [DashboardController::class, 'setGate'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.gate');

// Rute Edit Profil User (Laravel Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
