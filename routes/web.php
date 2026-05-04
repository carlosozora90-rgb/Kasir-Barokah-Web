<?php

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetugasController; // 1. WAJIB IMPORT INI JIR!
use Illuminate\Support\Facades\Route;

// Route Auth (Bisa diakses tanpa login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Kunci semua route di dalam sini pake Middleware 'auth'
Route::middleware(['auth'])->group(function () {
    
    // Halaman utama langsung ke daftar produk
    Route::get('/', [ProdukController::class, 'index']);

    // Jalur sakti CRUD Produk
    Route::resource('produk', ProdukController::class);

    // Jalur Kasir
    Route::get('/kasir', [TransaksiController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/simpan', [TransaksiController::class, 'simpan']);

    // 2. JALUR MANAGE STAFF (Biar nggak 404 lagi)
    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');
});