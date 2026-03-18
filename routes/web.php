<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Owner\OwnerDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');
Route::view('/home', 'guest.home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');

    Route::get('/customer/register', [RegisterController::class, 'showCustomer'])->name('register.customer');
    Route::post('/customer/register', [RegisterController::class, 'storeCustomer'])->name('register.customer.store');
});

Route::view('/owner/register', 'auth.register_owner')->name('register.owner');

Route::middleware('auth')->get('/dashboard', function () {
    $role = Auth::user()?->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'owner' => redirect()->route('owner.dashboard'),
        default => redirect()->route('customer.dashboard'),
    };
})->name('dashboard.redirect');

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::view('/properti', 'admin.property.verification')->name('property');
    Route::get('/user', [AdminUserController::class, 'index'])->name('user');
    Route::view('/booking', 'admin.booking.monitoring')->name('booking');
    Route::view('/laporan', 'admin.transaction.report')->name('report');
    Route::view('/pengaturan', 'admin.settings.index')->name('settings');
});

Route::middleware(['auth', 'owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::view('/cariproperti', 'customer.property.list')->name('search');
    Route::view('/bookingsaya', 'customer.booking.booking_history')->name('booking.history');
    Route::view('/pengaturan', 'customer.settings')->name('settings');
});
