<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\ControllerBook;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\Owner\BookController as OwnerBookController;

// ==========================
// LOGIN & LOGOUT
// ==========================
Route::get('/', [SesiController::class, 'index'])->name('login');
Route::post('/login', [SesiController::class, 'login'])->name('login.post');
Route::post('/logout', [SesiController::class, 'logout'])->name('logout');


// ==========================
// ADMIN ROUTES
// ==========================
Route::get('/admin', [ControllerBook::class, 'showBook'])->name('admin');
Route::get('/rincian/{id}', [ControllerBook::class, 'show'])->name('book.show');
Route::get('/detail', [ControllerBook::class, 'detail'])->name('detail');

// Form tambah buku
Route::get('/create', [ControllerBook::class, 'create'])->name('create');
Route::post('/book', [ControllerBook::class, 'store'])->name('books.store');

// Edit & hapus buku (buat halaman rincian)
Route::get('/rincian/{id}/edit', [ControllerBook::class, 'edit'])->name('rincians_edit');
Route::delete('/rincian/{id}', [ControllerBook::class, 'destroy'])->name('rincians_hapus');

// ==========================
// OWNER ROUTES
// ==========================
Route::get('/owner', [OwnerBookController::class, 'showBook'])->name('owner');

// ==========================
// KATEGORI ROUTES
// ==========================
Route::get('/kategori', [KategoriController::class, 'from'])->name('kategori');

// ==========================
// USER ROUTES
// ==========================
Route::get('/user', [ControllerBook::class, 'user'])->name('users.user');

// ==========================
// KASIR ROUTES
// ==========================
Route::get('/kasir/dashboard', [KasirController::class, 'dashboard'])->name('kasir.dashboard');
Route::get('/kasir/kategori', [KasirController::class, 'kategori'])->name('kasir.kategori');
Route::get('/kasir/transaksi', [KasirController::class, 'transaksi'])->name('kasir.transaksi');
