<?php

use App\Http\Controllers\RoomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KostProfileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman depan
Route::get('/', function () {
    return view('welcome');
});

// Grup Route yang harus Login
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route Manajemen Kamar (Ditulis Manual satu per satu biar jelas)
    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');           // Daftar Kamar
    Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');   // Form Tambah
    Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');           // Simpan Kamar Baru
    Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');  // Form Edit
    Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');   // Update Data
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy'); // Hapus Kamar

    // Route Profil Kost (Fix Error Route Not Defined)
    Route::get('/kost-profile', [KostProfileController::class, 'edit'])->name('kost.profile.edit');
    Route::put('/kost-profile', [KostProfileController::class, 'update'])->name('kost.profile.update');

    // Route Profil User (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';