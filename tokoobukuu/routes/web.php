<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/', [AuthController::class, 'prosesData'])->name('prosesData');

Route::middleware(['AuthAccess'])->group(function () {

Route::get('/admin', fn() => view('admin.dashboard'))->name('admin')->middleware('AuthAccess:admin');
Route::get('/owner', fn() => view('owner.dashboard'))->name('owner')->middleware('AuthAccess:owner');
Route::get('/kasir', fn() => view('kasir.dashboard'))->name('kasir')->middleware('AuthAccess:kasir');
});


// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');