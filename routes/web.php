<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;

// Redirect root ke dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Resource routes
Route::resource('dosen', DosenController::class);
Route::resource('mata_kuliah', MataKuliahController::class);