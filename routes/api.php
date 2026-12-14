<?php

use App\Http\Controllers\Api\MobileApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('mobile')->name('mobile.')->group(function (): void {
    Route::get('/info', [MobileApiController::class, 'info'])->name('info');
    Route::post('/register', [MobileApiController::class, 'register'])->name('register');
    Route::post('/login', [MobileApiController::class, 'login'])->name('login');

    Route::middleware('api.token')->group(function (): void {
        Route::get('/me', [MobileApiController::class, 'me'])->name('me');
        Route::patch('/profile', [MobileApiController::class, 'updateProfile'])->name('profile.update');
        Route::post('/parking', [MobileApiController::class, 'updateParking'])->name('parking.update');
        Route::post('/logout', [MobileApiController::class, 'logout'])->name('logout');

        Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function (): void {
            Route::post('/gate', [MobileApiController::class, 'setGate'])->name('gate');
            Route::post('/parking-code', [MobileApiController::class, 'parkingCode'])->name('parking-code');
            Route::post('/ocr-queue', [MobileApiController::class, 'manageOcrQueue'])->name('ocr-queue');
        });
    });
});
