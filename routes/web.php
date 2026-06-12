<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use App\Http\Controllers\Kurir\DashboardController as KurirDashboard;
use App\Http\Controllers\Customer\HomeController as CustomerHome;
use App\Http\Controllers\Customer\PesananController;
use Illuminate\Support\Facades\Route;

// ============================================================
// PUBLIC ROUTES (Tanpa Login)
// ============================================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ============================================================
// ============================================================
// ADMIN ROUTES (Login + Role: Admin)
// ============================================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Kelola Paket (CRUD)
    Route::resource('paket', \App\Http\Controllers\Admin\PaketController::class);

    // Kelola Pesanan
    Route::get('/pesanan', [\App\Http\Controllers\Admin\PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pemesanan}', [\App\Http\Controllers\Admin\PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pemesanan}/status', [\App\Http\Controllers\Admin\PesananController::class, 'updateStatus'])->name('pesanan.update-status');

    // Kelola Customer
    Route::get('/customer', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('customer.index');
    Route::get('/customer/{pelanggan}', [\App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('customer.show');
});

// ============================================================
// OWNER ROUTES (Login + Role: Owner)
// ============================================================
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboard::class, 'index'])->name('dashboard');
    Route::get('/download-laporan', [OwnerDashboard::class, 'downloadLaporan'])->name('download-laporan');
});

// ============================================================
// KURIR ROUTES (Login + Role: Kurir)
// ============================================================
Route::middleware(['auth', 'role:kurir'])->prefix('kurir')->name('kurir.')->group(function () {
    Route::get('/dashboard', [KurirDashboard::class, 'index'])->name('dashboard');
    Route::patch('/pengiriman/{pemesanan}', [KurirDashboard::class, 'updateStatus'])->name('update-status');
});
// ============================================================
// CUSTOMER ROUTES (Login + Role: Customer)
// ============================================================
Route::middleware(['auth', 'role:cust'])->prefix('customer')->name('customer.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [CustomerHome::class, 'index'])->name('dashboard');

    // Pemesanan
    Route::get('/paket/{paket}/pesan', [PesananController::class, 'create'])->name('paket.pesan');
    Route::post('/paket/{paket}/pesan', [PesananController::class, 'store'])->name('paket.pesan.store');
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pemesanan}', [PesananController::class, 'show'])->name('pesanan.show');
});

// ============================================================
// AUTH ROUTES (Bawaan Laravel Breeze - JANGAN DIHAPUS)
// ============================================================
require __DIR__ . '/auth.php';

