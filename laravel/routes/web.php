<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// MVP Operational Routes (menggunakan group untuk skalabilitas)
Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::view('/', 'inventory.index')->name('index');
});

Route::prefix('devices')->name('devices.')->group(function () {
    Route::view('/', 'devices.index')->name('index');
});

Route::prefix('activity')->name('activity.')->group(function () {
    Route::view('/', 'activity.index')->name('index');
});

Route::prefix('alerts')->name('alerts.')->group(function () {
    Route::view('/', 'alerts.index')->name('index');
});


require __DIR__.'/auth.php';
