<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;

// ==========================================
// AUTH ROUTES
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login',  [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// ==========================================
// PROTECTED ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── CRUD Mahasiswa ──────────────────────────────────────────────────
    Route::resource('mahasiswa', MahasiswaController::class);

    // Export CSV (Tugas 4) — harus sebelum resource agar tidak bentrok
    Route::get('mahasiswa-export', [MahasiswaController::class, 'exportCsv'])
         ->name('mahasiswa.export');

    // Import CSV (Tugas 5)
    Route::get('mahasiswa-import',  [MahasiswaController::class, 'importForm'])
         ->name('mahasiswa.import.form');
    Route::post('mahasiswa-import', [MahasiswaController::class, 'importCsv'])
         ->name('mahasiswa.import');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // Download template CSV
    Route::get('mahasiswa-template', function () {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_mahasiswa.csv"',
        ];
        $callback = function () {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, [
                'nim', 'nama', 'email', 'jenis_kelamin',
                'tanggal_lahir', 'alamat', 'no_hp',
                'prodi', 'angkatan', 'ipk', 'status',
            ]);
            // Contoh data
            fputcsv($handle, [
                '2024001001', 'Budi Santoso', 'budi@student.ac.id', 'L',
                '2005-01-15', 'Jl. Merdeka No.1', '08123456789',
                'Informatika', '2024', '3.50', 'aktif',
            ]);
            fclose($handle);
        };
        return response()->stream($callback, 200, $headers);
    })->name('mahasiswa.template');

    // ── CRUD Dosen ──────────────────────────────────────────────────────
    Route::resource('dosen', DosenController::class);

    // ── CRUD Mata Kuliah ────────────────────────────────────────────────
    Route::resource('mata_kuliah', MataKuliahController::class);

});