<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;

// ==========================================
// AUTH ROUTES
// ==========================================

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman login (GET)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Proses login (POST)
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// MAHASISWA ROUTES (dilindungi middleware auth)
// ==========================================

Route::middleware('auth')->group(function () {

    // Dashboard / index mahasiswa
    Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');

    // Create mahasiswa
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');

    // Edit / Update mahasiswa
    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');

    // Delete mahasiswa
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
});