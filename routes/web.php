<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Root route - Redirect to dashboard based on role
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->role === 'siswa') {
            return redirect()->route('siswa.dashboard');
        }
    }
    return redirect()->route('login');
})->name('root');

// Auth Routes (Login, Register, dll)
Auth::routes();

// PERBAIKAN: Home route sekarang redirect berdasarkan role
// Jadi setelah login, user langsung ke dashboard masing-masing
Route::get('/home', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif (Auth::user()->role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    }
    return redirect('/');
})->name('home')->middleware('auth');

// Admin Routes - Only for Admin role
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/aspirasi', [AdminController::class, 'listAspirasi'])->name('list-aspirasi');
    Route::get('/aspirasi/{id}', [AdminController::class, 'detailAspirasi'])->name('detail-aspirasi');
    Route::post('/aspirasi/{id}/status', [AdminController::class, 'updateStatus'])->name('update-status');
    Route::post('/aspirasi/{id}/umpan-balik', [AdminController::class, 'storeUmpanBalik'])->name('store-umpan-balik');
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    
    // Kategori Management
    Route::resource('kategori', KategoriController::class)->except(['show']);
});

// Siswa Routes - Only for Siswa role
Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'siswa'])->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/form-aspirasi', [SiswaController::class, 'formAspirasi'])->name('form-aspirasi');
    Route::post('/aspirasi', [SiswaController::class, 'storeAspirasi'])->name('aspirasi.store');
    Route::get('/histori', [SiswaController::class, 'historiAspirasi'])->name('histori');
    Route::get('/aspirasi/{id}', [SiswaController::class, 'detailAspirasi'])->name('detail-aspirasi');
});

// API Routes for AJAX - Authenticated users only
Route::prefix('api')->middleware('auth')->group(function () {
    Route::get('/aspirasi/filter', [AspirasiController::class, 'getAspirasiByFilter'])->name('api.aspirasi.filter');
});