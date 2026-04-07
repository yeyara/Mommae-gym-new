<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('kasir')->name('kasir.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Kasir\DashboardController::class, 'index'])->name('dashboard');
    
    // Aktivitas
    Route::get('/aktivitas', [App\Http\Controllers\Kasir\AktivitasController::class, 'index'])->name('aktivitas');
    
    // MEMBERSHIP
    Route::prefix('membership')->name('membership.')->group(function () {
        Route::get('/paket', [App\Http\Controllers\Kasir\MembershipController::class, 'index'])->name('paket');
        Route::post('/cart/add', [App\Http\Controllers\Kasir\MembershipController::class, 'addToCart'])->name('cart.add');
        Route::post('/cart/remove', [App\Http\Controllers\Kasir\MembershipController::class, 'removeFromCart'])->name('cart.remove');
        Route::post('/cart/update', [App\Http\Controllers\Kasir\MembershipController::class, 'updateCart'])->name('cart.update');
        Route::get('/checkout', [App\Http\Controllers\Kasir\MembershipController::class, 'showCheckout'])->name('checkout');
        Route::post('/process', [App\Http\Controllers\Kasir\MembershipController::class, 'processCheckout'])->name('process');
        Route::get('/pembayaran', [App\Http\Controllers\Kasir\MembershipController::class, 'showPembayaran'])->name('pembayaran');
        Route::post('/pembayaran/proses', [App\Http\Controllers\Kasir\MembershipController::class, 'prosesPembayaran'])->name('pembayaran.proses');
        Route::get('/cetak-struk/{id}', [App\Http\Controllers\Kasir\MembershipController::class, 'cetakStruk'])->name('cetak.struk');
        Route::get('/cetak-kartu/{id}', [App\Http\Controllers\Kasir\MembershipController::class, 'cetakKartu'])->name('cetak.kartu');

        // RENEW MEMBERSHIP
        Route::post('/renew', [App\Http\Controllers\Kasir\MembershipController::class, 'renew'])->name('renew');
    });
    
    // PENJUALAN PRODUK
        Route::get('/produk', [App\Http\Controllers\Kasir\PenjualanController::class, 'index'])->name('produk');
        Route::post('/produk/cart/add', [App\Http\Controllers\Kasir\PenjualanController::class, 'addToCart'])->name('produk.cart.add');
        Route::post('/produk/cart/remove', [App\Http\Controllers\Kasir\PenjualanController::class, 'removeFromCart'])->name('produk.cart.remove');
        Route::post('/produk/cart/update', [App\Http\Controllers\Kasir\PenjualanController::class, 'updateCart'])->name('produk.cart.update');
        Route::get('/produk/checkout', [App\Http\Controllers\Kasir\PenjualanController::class, 'showCheckout'])->name('produk.checkout');
        Route::post('/produk/process', [App\Http\Controllers\Kasir\PenjualanController::class, 'processCheckout'])->name('produk.process');
        Route::get('/produk/cetak-struk', [App\Http\Controllers\Kasir\PenjualanController::class, 'cetakStruk'])->name('produk.cetak.struk');
    
   // CHECK-IN MEMBER
        Route::get('/checkin', [App\Http\Controllers\Kasir\CheckinController::class, 'index'])->name('checkin');
        Route::post('/checkin', [App\Http\Controllers\Kasir\CheckinController::class, 'store'])->name('checkin.store');
        Route::get('/checkin/search', [App\Http\Controllers\Kasir\CheckinController::class, 'search'])->name('checkin.search');
        Route::post('/membership/renew', [App\Http\Controllers\Kasir\MembershipController::class, 'renew'])->name('membership.renew');
        
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Kelola Membership (Paket & Member)
    Route::prefix('membership')->name('membership.')->group(function () {
        // Paket
        Route::get('/paket', [App\Http\Controllers\Admin\MembershipController::class, 'paketIndex'])->name('paket');
        Route::post('/paket', [App\Http\Controllers\Admin\MembershipController::class, 'paketStore'])->name('paket.store');
        Route::put('/paket/{id}', [App\Http\Controllers\Admin\MembershipController::class, 'paketUpdate'])->name('membership.paket.update');
        Route::delete('/paket/{id}', [App\Http\Controllers\Admin\MembershipController::class, 'paketDestroy'])->name('paket.destroy');
        Route::post('/paket/{id}/toggle-status', [App\Http\Controllers\Admin\MembershipController::class, 'toggleStatus'])->name('membership.paket.toggle-status');
        
        // Member
        Route::get('/member', [App\Http\Controllers\Admin\MembershipController::class, 'memberIndex'])->name('member');
        Route::post('/member', [App\Http\Controllers\Admin\MembershipController::class, 'memberStore'])->name('member.store');
        Route::put('/member/{id}', [App\Http\Controllers\Admin\MembershipController::class, 'memberUpdate'])->name('member.update');
        Route::delete('/member/{id}', [App\Http\Controllers\Admin\MembershipController::class, 'memberDestroy'])->name('member.destroy');
    });
    
        // Kelola Produk (Admin)
        Route::resource('produk', App\Http\Controllers\Admin\ProdukController::class);
        Route::post('/produk/{id}/tambah-stok', [App\Http\Controllers\Admin\ProdukController::class, 'tambahStok'])->name('produk.tambah-stok');
    
        // Kelola Transaksi (Lihat Semua)
        Route::get('/transaksi', [App\Http\Controllers\Admin\TransaksiController::class, 'index'])->name('transaksi');
        Route::get('/transaksi/{id}', [App\Http\Controllers\Admin\TransaksiController::class, 'show'])->name('transaksi.show');
        Route::get('/transaksi/detail/{id}', [App\Http\Controllers\Admin\TransaksiController::class, 'detail'])->name('transaksi.detail');
    
    // Kelola User
    Route::resource('user', App\Http\Controllers\Admin\UserController::class);
    Route::post('/user/{id}/toggle-status', [App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('user.toggle-status');
    Route::post('/user/{id}/update-role', [App\Http\Controllers\Admin\UserController::class, 'updateRole'])->name('user.update-role');
});

// ==================== OWNER ROUTES ====================
Route::middleware(['auth', 'owner'])->prefix('owner')->name('owner.')->group(function () {
    
    // Dashboard Owner
    Route::get('/dashboard', [App\Http\Controllers\Owner\DashboardController::class, 'index'])->name('dashboard');
    
    // Laporan Penjualan
    Route::get('/laporan/penjualan', [App\Http\Controllers\Owner\LaporanPenjualanController::class, 'index'])->name('laporan.penjualan');
    Route::get('/laporan/penjualan/detail-membership/{id}', [App\Http\Controllers\Owner\LaporanPenjualanController::class, 'detailMembership'])->name('laporan.penjualan.detail-membership');
    Route::get('/laporan/penjualan/detail-produk/{id}', [App\Http\Controllers\Owner\LaporanPenjualanController::class, 'detailProduk'])->name('laporan.penjualan.detail-produk');
    Route::post('/laporan/penjualan/export-excel', [App\Http\Controllers\Owner\LaporanPenjualanController::class, 'exportExcel'])->name('laporan.penjualan.export.excel');
    Route::post('/laporan/penjualan/export-pdf', [App\Http\Controllers\Owner\LaporanPenjualanController::class, 'exportPdf'])->name('laporan.penjualan.export.pdf');
    
    // Laporan Member
    Route::get('/laporan/member', [App\Http\Controllers\Owner\LaporanMemberController::class, 'index'])->name('laporan.member');
    Route::get('/laporan/member/detail/{id}', [App\Http\Controllers\Owner\LaporanMemberController::class, 'detail'])->name('laporan.member.detail');
    Route::post('/laporan/member/export-excel', [App\Http\Controllers\Owner\LaporanMemberController::class, 'exportExcel'])->name('laporan.member.export.excel');
    Route::post('/laporan/member/export-pdf', [App\Http\Controllers\Owner\LaporanMemberController::class, 'exportPdf'])->name('laporan.member.export.pdf');
    
    // Laporan Check-in
    Route::get('/laporan/checkin', [App\Http\Controllers\Owner\LaporanCheckinController::class, 'index'])->name('laporan.checkin');
    Route::post('/laporan/checkin/export-excel', [App\Http\Controllers\Owner\LaporanCheckinController::class, 'exportExcel'])->name('laporan.checkin.export.excel');
    Route::post('/laporan/checkin/export-pdf', [App\Http\Controllers\Owner\LaporanCheckinController::class, 'exportPdf'])->name('laporan.checkin.export.pdf');
    
    // Laporan User (Log Aktivitas)
    Route::get('/laporan/user', [App\Http\Controllers\Owner\LogAktivitasController::class, 'index'])->name('laporan.user');
    Route::post('/laporan/user/export-excel', [App\Http\Controllers\Owner\LogAktivitasController::class, 'exportExcel'])->name('laporan.user.export.excel');
    Route::post('/laporan/user/export-pdf', [App\Http\Controllers\Owner\LogAktivitasController::class, 'exportPdf'])->name('laporan.user.export.pdf');
});

require __DIR__.'/auth.php';