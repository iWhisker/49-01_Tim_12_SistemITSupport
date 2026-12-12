<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\ArtikelSolusiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GangguanController;
use App\Http\Controllers\TeknisiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama: arahkan ke dashboard jika sudah login, atau ke login jika belum
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Rute Autentikasi (hanya untuk pengunjung yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Logout & Dashboard bersama (untuk semua user yang sudah login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Modul Individu A: Master Jenis Gangguan & Prioritas IT (akses: admin & kategori)
Route::middleware(['auth', 'role:admin,kategori'])->group(function () {
    Route::get('/kategori', [GangguanController::class, 'index'])->name('kategori.index');
    Route::get('/gangguan', [GangguanController::class, 'index'])->name('gangguan.index');
    Route::post('/gangguan', [GangguanController::class, 'store'])->name('gangguan.store');
    Route::get('/gangguan/{id}/edit', [GangguanController::class, 'edit'])->name('gangguan.edit');
    Route::put('/gangguan/{id}', [GangguanController::class, 'update'])->name('gangguan.update');
    Route::delete('/gangguan/{id}', [GangguanController::class, 'destroy'])->name('gangguan.destroy');
});

// Modul Individu B: Teknisi / Support Staff (akses: admin & teknisi)
Route::middleware(['auth', 'role:admin,teknisi'])->group(function () {
    Route::resource('teknisi', TeknisiController::class)
        ->parameters(['teknisi' => 'teknisi'])
        ->except(['show']);
});

// Modul Individu C: Knowledge Base / Artikel Solusi (akses: admin & kb)
Route::middleware(['auth', 'role:admin,kb'])->group(function () {
    Route::get('/knowledge-base', [ArtikelController::class, 'index'])->name('kb.index');
    Route::resource('artikel', ArtikelController::class)->except(['show']);
    Route::resource('artikel-solusi', ArtikelSolusiController::class)->except(['show']);
});

// Endpoint API untuk T0
Route::get('/api/status', function () {
    return response()->json([
        'status' => 'success',
        'aplikasi' => 'Sistem IT Support',
        'pesan' => 'API berhasil dijalankan'
    ]);
});