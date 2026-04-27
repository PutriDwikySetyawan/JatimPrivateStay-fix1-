<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\BookingMonitoringController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OwnerApprovalController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OwnerRegisterController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\Customer\TransactionController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\Owner\BookingController as OwnerBookingController;
use App\Http\Controllers\Owner\OwnerDashboardController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Guest\PropertyDetailController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::redirect('/', '/home');
Route::get('/home', [\App\Http\Controllers\Guest\HomeController::class, 'index'])->name('home');
Route::get('/home/properti/{property}', [PropertyDetailController::class, 'show'])->name('guest.property.show');

if (app()->environment('local')) {
    Route::get('/dev/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    })->name('dev.logout');
}

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');

Route::get('/registercustomer', [RegisterController::class, 'showCustomer'])->name('register.customer');
Route::post('/registercustomer', [RegisterController::class, 'storeCustomer'])->name('register.customer.store');

Route::get('/registerowner', [OwnerRegisterController::class, 'show'])->name('register.owner');
Route::post('/registerowner', [OwnerRegisterController::class, 'store'])->name('register.owner.store');

Route::middleware(['auth', 'active.user'])->get('/dashboard', function () {
    $role = Auth::user()?->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'owner' => redirect()->route('owner.dashboard'),
        default => redirect()->route('customer.dashboard'),
    };
})->name('dashboard.redirect');

Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active.user'])->post('/profile/photo', [ProfilePhotoController::class, 'update'])->name('profile.photo');
Route::middleware(['auth', 'active.user'])->post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
Route::middleware(['auth', 'active.user'])->post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
Route::middleware(['auth', 'active.user'])->post('/profile/bank', [ProfileController::class, 'updateBank'])->name('profile.bank');
Route::middleware(['auth', 'active.user'])->get('/booking/{booking}/review', [ReviewController::class, 'create'])->name('review.create');
Route::middleware(['auth', 'active.user'])->post('/review', [ReviewController::class, 'store'])->name('review.store');
Route::middleware(['auth', 'active.user'])->get('/property/{property}/reviews', [ReviewController::class, 'indexByProperty'])->name('review.property.index');

Route::middleware(['auth', 'active.user', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::get('/ownerpending', [OwnerApprovalController::class, 'index'])->name('owner.pending');
    Route::post('/owners/{owner}/approve', [OwnerApprovalController::class, 'approve'])->name('owner.approve');
    Route::post('/owners/{owner}/reject', [OwnerApprovalController::class, 'reject'])->name('owner.reject');
    Route::post('/owner/{id}/approve', [OwnerController::class, 'approve']);
    Route::post('/owner/{id}/reject', [OwnerController::class, 'reject']);

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/properti', [\App\Http\Controllers\Admin\PropertyVerificationController::class, 'index'])->name('property');
    Route::post('/properti/{property}/status', [\App\Http\Controllers\Admin\PropertyVerificationController::class, 'updateStatus'])->name('property.status');
    Route::get('/properti/{property}', [\App\Http\Controllers\Admin\PropertyVerificationController::class, 'show'])->name('property.show');
    Route::get('/user', [AdminUserController::class, 'index'])->name('user');
    Route::get('/user/{user}', [AdminUserController::class, 'show'])->name('user.show');
    Route::post('/user/{user}/status', [AdminUserController::class, 'updateStatus'])->name('user.status');
    Route::delete('/user/{user}', [AdminUserController::class, 'destroy'])->name('user.destroy');
    Route::get('/owner', [\App\Http\Controllers\Admin\AdminOwnerController::class, 'index'])->name('owner');
    Route::get('/owner/{user}', [\App\Http\Controllers\Admin\AdminOwnerController::class, 'show'])->name('owner.show');
    Route::post('/owner/{user}/status', [\App\Http\Controllers\Admin\AdminOwnerController::class, 'updateStatus'])->name('owner.status');
    Route::get('/booking', [BookingMonitoringController::class, 'index'])->name('booking');
    Route::post('/booking/{booking}/approve', [BookingMonitoringController::class, 'approve'])->name('booking.approve');
    Route::post('/booking/{booking}/reject', [BookingMonitoringController::class, 'reject'])->name('booking.reject');
    Route::get('/laporan', [AdminTransactionController::class, 'index'])->name('report');
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'active.user', 'owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    Route::view('/pengaturan', 'owner.settings')->name('settings');
    Route::get('/bookingmasuk', [OwnerBookingController::class, 'index'])->name('booking.masuk');
    Route::get('/bookingmasuk/export-pdf', [OwnerBookingController::class, 'exportPdf'])->name('booking.export-pdf');
    Route::get('/statistik', [OwnerDashboardController::class, 'statistik'])->name('statistik');
    Route::get('/propertisaya', [\App\Http\Controllers\Owner\PropertyController::class, 'index'])->name('properties');
    Route::get('/properti-saya', [\App\Http\Controllers\Owner\PropertyController::class, 'index'])->name('properties.alt');
    Route::get('/tambahproperti', [\App\Http\Controllers\Owner\PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properti', [\App\Http\Controllers\Owner\PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properti/{property}', [\App\Http\Controllers\Owner\PropertyController::class, 'show'])->name('properties.show');
    Route::get('/properti/{property}/edit', [\App\Http\Controllers\Owner\PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properti/{property}', [\App\Http\Controllers\Owner\PropertyController::class, 'update'])->name('properties.update');
});

Route::middleware(['auth', 'active.user', 'customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/cariproperti', [\App\Http\Controllers\Customer\PropertyController::class, 'index'])->name('search');
    Route::get('/properti/{property}', [\App\Http\Controllers\Customer\PropertyController::class, 'show'])->name('property.show');
    Route::get('/transaksi/{property}', [TransactionController::class, 'show'])->name('transaction.show');
    Route::post('/transaksi/{property}/book', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/booking/{booking}/payment-proof', [BookingController::class, 'uploadPayment'])->name('booking.upload-proof');
    Route::post('/wishlist/{property}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/bookingsaya', [BookingController::class, 'history'])->name('booking.history');
    Route::view('/pengaturan', 'customer.settings')->name('settings');
});

Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
