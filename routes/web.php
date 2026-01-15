<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\TripController;
use App\Http\Controllers\Admin\MatatuController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\PassengerController;
use App\Models\Trip;
use App\Http\Controllers\PassengerNotificationController;
use App\Http\Controllers\Admin\BookingExportController;
use App\Http\Controllers\Admin\TripExportController;
use App\Http\Controllers\TripPController;
use App\Http\Controllers\Admin\PickupStationController;
use App\Http\Controllers\WelcomeController;




// ===========================
// 🏠 Landing Page
// ===========================
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// ===========================
// ✅ Redirect Logged-in Users
// ===========================
Route::middleware(['auth'])->get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

// ===========================
// 👤 Admin Profile Routes
// ===========================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===========================
// 🚌 PUBLIC BOOKING ROUTES (No Login Required)
// ===========================

// Show available trips
Route::get('trips', [TripPController::class, 'index'])->name('booking.trips');

// Book a trip
Route::get('/book/{trip}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book/{trip}', [BookingController::class, 'store'])->name('booking.store');
Route::get('/passenger/notifications', [PassengerNotificationController::class, 'index'])->name('passenger.notifications');
Route::get('/receipt/download/{booking}', [BookingController::class, 'downloadReceipt'])
    ->name('passenger.receipt.download');



// Check booking status by reference
Route::get('/booking-status/{reference}', [BookingController::class, 'checkStatus'])->name('booking.status');

// Mpesa payments (NO LOGIN)
Route::post('/pay', [MpesaController::class, 'stkPush'])->name('mpesa.pay');
Route::post('/mpesa/callback', [MpesaController::class, 'stkCallback'])->name('mpesa.callback');

// ===========================
// 🌍 Passenger Dashboard (No Login Required)
// ===========================
Route::prefix('passenger')->name('passenger.')->group(function () {
    Route::get('/dashboard', [PassengerController::class, 'dashboard'])->name('dashboard');
});

// ==========================
// 🛠️ ADMIN PANEL ROUTES (Login Required)
// ==========================
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('/admins', AdminUserController::class);
    Route::resource('/trips', TripController::class)->except(['show']);
    Route::resource('/matatus', MatatuController::class);
    Route::resource('/bookings', AdminBookingController::class);
    Route::resource('/users', AdminUserController::class);

    // Booking exports
    Route::post('/bookings/export', [BookingExportController::class, 'export'])->name('bookings.export');

    // Trip exports
    Route::get('/trips/export', [TripExportController::class, 'export'])->name('trips.export');
    Route::get('/trips/{trip}/full-receipt', [AdminBookingController::class, 'downloadFullReceipt'])->name('bookings.full-receipt');




    // Admin profile
    Route::get('/profile', [AdminProfileController::class, 'profile'])->name('profile');
    Route::patch('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('trips/{trip}/pickup-stations/create', [PickupStationController::class, 'create'])->name('pickup-stations.create');
    Route::post('trips/{trip}/pickup-stations', [PickupStationController::class, 'store'])->name('pickup-stations.store');
});








// ✅ Auth routes for Admin only
require __DIR__.'/auth.php';
