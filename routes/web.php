<?php

use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPackageController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminPhotoController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PhotoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ================= HALAMAN UTAMA =================
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pelanggan.dashboard');
    }

    return view('landing');
})->name('landing');


// ================= AUTHENTICATION =================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});


// ================= ROUTE AUTH =================
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/payments/{payment}/bukti', [PaymentController::class, 'showBukti'])->name('payments.bukti');

    Route::get('/photos/{photo}/download', [PhotoController::class, 'download'])
        ->middleware('signed')
        ->name('photos.download');

    // NOTIFICATIONS
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

    // RECEIPT
    Route::get('/bookings/{booking}/struk', [PaymentController::class, 'receipt'])
        ->name('pelanggan.booking.receipt');


    // ================= ADMIN =================
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // DASHBOARD
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/notifications', [AdminDashboardController::class, 'notifications'])->name('notifications.index');

            // BOOKING
            Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
            Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
            Route::post('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('bookings.approve');
            Route::post('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
            Route::post('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');

            // PAYMENT
            Route::post('/payments/{payment}/confirm', [AdminBookingController::class, 'confirmPayment'])->name('payments.confirm');
            Route::post('/payments/{payment}/reject', [AdminBookingController::class, 'rejectPayment'])->name('payments.reject');

            // BLOCKED SCHEDULES
            Route::get('/blocked-schedules', [AdminBookingController::class, 'blockedIndex'])->name('blocked.index');
            Route::post('/blocked-schedules', [AdminBookingController::class, 'blockedStore'])->name('blocked.store');
            Route::delete('/blocked-schedules/{blockedSchedule}', [AdminBookingController::class, 'blockedDestroy'])->name('blocked.destroy');

            // SERVICES & PACKAGES
            Route::resource('/services', AdminServiceController::class)->except(['show']);
            Route::resource('/packages', AdminPackageController::class)->except(['show']);

            // PHOTOS
            Route::get('/photos', [AdminPhotoController::class, 'index'])->name('photos.index');
            Route::get('/photos/{booking}', [AdminPhotoController::class, 'show'])->name('photos.show');
            Route::post('/photos/{booking}', [AdminPhotoController::class, 'store'])->name('photos.store');
            Route::post('/photos/{booking}/status', [AdminPhotoController::class, 'updateStatus'])->name('photos.updateStatus');
            Route::delete('/photos/{photo}', [AdminPhotoController::class, 'destroy'])->name('photos.destroy');

            // TRANSACTIONS
            Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
            Route::post('/payments/booking/{booking}/cash', [AdminPaymentController::class, 'recordCash'])->name('payments.cash');
            Route::get('/transactions/history', [AdminPaymentController::class, 'history'])->name('transactions.history');

            // REPORTS
            Route::get('/reports', [AdminPaymentController::class, 'report'])->name('reports.index');
            Route::get('/reports/export-csv', [AdminPaymentController::class, 'exportCsv'])->name('reports.csv');
        });


    // ================= PELANGGAN =================
    Route::middleware('role:pelanggan')
        ->prefix('pelanggan')
        ->group(function () {

            // DASHBOARD
            Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('pelanggan.dashboard');
            Route::get('/profil', [BookingController::class, 'profil'])->name('pelanggan.profil');
            Route::get('/layanan', [BookingController::class, 'layanan'])->name('pelanggan.layanan');
            Route::get('/galeri', [BookingController::class, 'galeri'])->name('pelanggan.galeri');

            // BOOKING
            Route::get('/booking/create', [BookingController::class, 'create'])->name('pelanggan.booking.create');
            Route::post('/booking', [BookingController::class, 'store'])->name('pelanggan.booking.store');
            Route::get('/booking', [BookingController::class, 'index'])->name('pelanggan.booking.index');

            // PAYMENT
            Route::get('/booking/{booking}/bayar', [PaymentController::class, 'create'])->name('pelanggan.booking.pay');
            Route::post('/booking/{booking}/bayar', [PaymentController::class, 'store'])->name('pelanggan.booking.pay.store');

            // PHOTOS
            Route::get('/booking/{booking}/photos', [BookingController::class, 'photos'])->name('pelanggan.booking.photos');
            Route::post('/booking/{booking}/penyerahan', [BookingController::class, 'updatePenyerahan'])->name('pelanggan.booking.penyerahan');

            // PHOTO STORAGE
            Route::get('/penyimpanan', [BookingController::class, 'penyimpanan'])->name('pelanggan.penyimpanan');
        });
});