<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FirebaseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/download/android', [DashboardController::class, 'downloadAndroid'])
    ->name('mobile.download.android');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return view('admin.dashboard');
    }

    return view('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/user/parking', [DashboardController::class, 'updateUserParking'])
    ->middleware(['auth', 'verified'])
    ->name('user.parking');

Route::get('/admin/control', function () {
    return view('admin.control');
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.control');

Route::post('/admin/parking-code', [DashboardController::class, 'parkingCode'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.parking-code');

Route::post('/admin/gate', [DashboardController::class, 'setGate'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.gate');

Route::post('/admin/ocr-queue', [DashboardController::class, 'manageOcrQueue'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('admin.ocr-queue');

Route::get('/api/firebase/status', [FirebaseController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('firebase.status');

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
