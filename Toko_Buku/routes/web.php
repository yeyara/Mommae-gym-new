<?php

use App\Http\Controllers\Controlleruser;
use App\Http\Controllers\ControllerBook;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\Owner\BookController as OwnerBookController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\TransactionController; 
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; 

// ==========================
// LOGIN & LOGOUT
// ==========================
Route::get('/', [SesiController::class, 'index'])->name('login');
Route::post('/login', [SesiController::class, 'login'])->name('login.post');
Route::post('/logout', [SesiController::class, 'logout'])->name('logout');

// ==========================
// ROUTES TANPA MIDDLEWARE
// ==========================

// Admin dan Owner
Route::get('/admin', [ControllerBook::class, 'showBook'])->name('admin');
Route::get('/owner', [OwnerBookController::class, 'showBook'])->name('owner');

// Detail buku
Route::get('/detailbuku/{id}', [ControllerBook::class, 'detailbuku'])->name('detailbuku');

// Kasir
Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.dashboard');
Route::get('/kasir/transaksi', [KasirController::class, 'showTransaksi'])->name('kasir.transaksi');
Route::get('/kasir/katalog', [KasirController::class, 'katalog'])->name('kasir.katalog');
Route::get('/kasir/keranjang', [KasirController::class, 'keranjang'])->name('kasir.keranjang');
Route::delete('/keranjang/hapus/{id}', [KasirController::class, 'hapusDariKeranjang'])->name('kasir.keranjang.hapus');
Route::post('/kasir/keranjang/tambah/{bookId}', [KasirController::class, 'tambahKeranjang'])->name('kasir.keranjang.tambah');
Route::post('/kasir/transaksi/selesai', [KasirController::class, 'selesaikanTransaksi'])->name('kasir.transaksi.selesai');
Route::get('/kasir/struk/{transaksi}', [KasirController::class, 'struk'])->name('kasir.struk');
Route::post('/kasir/transaksi/finalisasi', [KasirController::class, 'finalisasiTransaksi'])->name('kasir.transaksi.finalisasi');
Route::get('/kasir/buku/cari', [KasirController::class, 'cariBuku'])->name('kasir.buku.cari');
Route::get('/kasir/riwayat', [KasirController::class, 'riwayat'])->name('kasir.riwayat');
Route::get('/kasir/pembelian_buku', [KasirController::class, 'pembelianBuku'])->name('kasir.pembelian');

// Buku (Admin/Owner)
Route::get('/rincians/rincian/{id}', [ControllerBook::class, 'show'])->name('book.show');
Route::get('/rincians/{id}/edit', [ControllerBook::class, 'edit'])->name('rincians.edit');
Route::put('/rincians/{id}', [ControllerBook::class, 'update'])->name('rincians.update');
Route::delete('/rincians/{id}', [ControllerBook::class, 'hapus'])->name('rincians.hapus');
Route::get('/books/book', [ControllerBook::class, 'book'])->name('book');
Route::get('/books/create', [ControllerBook::class, 'create'])->name('create');
Route::post('/books/book', [ControllerBook::class, 'store'])->name('books.store');

// Kategori
Route::resource('kategori', KategoriController::class)->except(['create']);
Route::get('/kategoris/kategori', [KategoriController::class, 'from'])->name('kategori.from');

// Detail Buku
Route::get('/details/detail', [ControllerBook::class, 'detail'])->name('detail');
Route::get('/details/tambah', [DetailController::class, 'create'])->name('details.create');
Route::post('/details', [DetailController::class, 'store'])->name('details.store');
Route::get('/details/{detail}/edit', [DetailController::class, 'edit'])->name('details.edit');
Route::put('/details/{detail}', [DetailController::class, 'update'])->name('details.update');
Route::delete('/details/{detail}', [DetailController::class, 'destroy'])->name('details.destroy');

// User (Admin)
Route::get('/users/user', [ControllerBook::class, 'user'])->name('user');
Route::get('/users/hapus', [UserController::class, 'hapususer'])->name('users.hapususer');
Route::put('/users/update', [UserController::class, 'update'])->name('users.update');
Route::get('/users/edit', [UserController::class, 'edituser'])->name('users.edituser');
Route::get('/users/tambah', [UserController::class, 'create'])->name('users.create');
Route::post('/users/tambah', [UserController::class, 'store'])->name('users.store');
