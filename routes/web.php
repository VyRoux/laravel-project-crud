<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;

// Dashboard
Route::get('/', [ProductController::class, 'dashboard'])->name('dashboard');

// Product (TANPA S)
Route::resource('product', ProductController::class);

// Product Trash - PERBAIKI NAMA ROUTE
Route::get('/product-trash', [ProductController::class, 'trash'])->name('product.trash');
Route::post('/product-trash/{id}/restore', [ProductController::class, 'restore'])->name('product.restore');
Route::delete('/product-trash/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('product.forceDelete');

// Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class);

// Mahasiswa Trash - PERBAIKI NAMA ROUTE
Route::get('/mahasiswa-trash', [MahasiswaController::class, 'trash'])->name('mahasiswa.trash');
Route::post('/mahasiswa-trash/{id}/restore', [MahasiswaController::class, 'restore'])->name('mahasiswa.restore');
Route::delete('/mahasiswa-trash/{id}/force-delete', [MahasiswaController::class, 'forceDelete'])->name('mahasiswa.forceDelete');

// Auth
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');