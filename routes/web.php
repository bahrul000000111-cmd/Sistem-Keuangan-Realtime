<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\SpmController;
use App\Http\Controllers\DashboardController;

// Halaman utama
Route::get('/', function () {
    return redirect('/login'); // Langsung arahkan ke halaman login
});

// Route khusus Staff & Admin lihat semua SPM
Route::get('spm/kelola', [App\Http\Controllers\SpmController::class, 'kelola'])->name('spm.kelola')->middleware('auth');

// Route daftar SPM yang sudah dihapus
Route::get('spm/trashed', [SpmController::class, 'trashed'])->name('spm.trashed')->middleware('auth');

// Route Divisi
// Route::resource('divisi', DivisiController::class);

//Route untuk dashboard
Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.index')->middleware('auth');

// Route SPM 
Route::resource('spm', SpmController::class)->middleware('auth');

// Route restore SPM
Route::get('spm/{id}/restore', [SpmController::class, 'restore'])->name('spm.restore')->middleware('auth');

//Route hapus permanen SPM
Route::delete('spm/{id}/force-delete', [SpmController::class, 'forceDelete'])->name('spm.forceDelete')->middleware('auth');

// Route untuk halaman status SPM milik user sendiri
Route::get('spm/myspm', [SpmController::class, 'myspm'])->name('spm.my')->middleware('auth');

// Route untuk admin/staff yang perlu lihat SPM
Route::get('spm/all', [SpmController::class, 'allSpm'])->name('spm.all')->middleware('auth');

// Auth dan Home
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');