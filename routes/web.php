<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use App\Http\Controllers\Kurir\DashboardController as KurirDashboard;
use App\Http\Controllers\Customer\HomeController as CustomerHome;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CustomerRegisterController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

require __DIR__ . '/auth.php';

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
});

// Owner routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboard::class, 'index'])->name('dashboard');
});

// Kurir routes
Route::middleware(['auth', 'role:kurir'])->prefix('kurir')->name('kurir.')->group(function () {
    Route::get('/dashboard', [KurirDashboard::class, 'index'])->name('dashboard');
});

// Customer routes
Route::middleware(['auth', 'role:cust'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerHome::class, 'index'])->name('dashboard');
});


// Route untuk Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route bawaan Breeze (Login/Register) - jangan dihapus
require __DIR__.'/auth.php';


// Route Register Customer
Route::get('/register-customer', [CustomerRegisterController::class, 'showRegistrationForm'])
    ->name('register.customer');
Route::post('/register-customer', [CustomerRegisterController::class, 'register']);
