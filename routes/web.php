<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeknisiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'kategori' => redirect()->route('kategori.index'),
            'teknisi'  => redirect()->route('teknisi.index'),
            'kb'       => redirect()->route('kb.index'),
            default    => redirect()->route('teknisi.index'),
        };
    }

    return redirect()->route('register');
});

// Rute Tamu (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Rute Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// --- TAB 1: MODUL TEKNISI (INDIVIDU B) ---
Route::middleware(['auth', 'role:admin,teknisi'])->group(function () {
    Route::get('/teknisi', [TeknisiController::class, 'index'])->name('teknisi.index');
    Route::get('/teknisi/create', [TeknisiController::class, 'create'])->name('teknisi.create');
    Route::post('/teknisi', [TeknisiController::class, 'store'])->name('teknisi.store');
    Route::get('/teknisi/{teknisi}', [TeknisiController::class, 'show'])->name('teknisi.show');
    Route::get('/teknisi/{teknisi}/edit', [TeknisiController::class, 'edit'])->name('teknisi.edit');
    Route::put('/teknisi/{teknisi}', [TeknisiController::class, 'update'])->name('teknisi.update');
    Route::delete('/teknisi/{teknisi}', [TeknisiController::class, 'destroy'])->name('teknisi.destroy');
});

// --- TAB 2: MODUL KATEGORI MASALAH IT (INDIVIDU A) ---
Route::middleware(['auth', 'role:admin,kategori'])->group(function () {
    Route::get('/kategori', function () {
        return view('teknisi.index', ['teknisis' => \App\Models\Teknisi::all()]);
    })->name('kategori.index');
});

// --- TAB 3: MODUL KNOWLEDGE BASE / FAQ (INDIVIDU C) ---
Route::middleware(['auth', 'role:admin,kb'])->group(function () {
    Route::get('/knowledge-base', function () {
        return view('teknisi.index', ['teknisis' => \App\Models\Teknisi::all()]);
    })->name('kb.index');
});