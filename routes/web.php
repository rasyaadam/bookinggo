<?php

use App\Http\Controllers\Admin\AdminFieldController;
// Admin Controllers
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LapanganController as AdminLapanganController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\UserController as AdminUserController; // Import the new AdminUserController
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\OwnerLoginController;
// Auth Controllers
use App\Http\Controllers\Pelanggan\BookingController;
// Owner Controllers
use App\Http\Controllers\Pelanggan\HomeController;
use App\Http\Controllers\Pelanggan\JadwalController;
use App\Http\Controllers\Pelanggan\LapanganController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\HargaKhususController;

use App\Http\Controllers\Owner\LapanganController as OwnerLapanganController;
// General Controllers
use App\Http\Controllers\Owner\LaporanController as OwnerLaporanController;

use App\Http\Controllers\Owner\ProfileController as OwnerProfileController;
use App\Http\Controllers\Pelanggan\PembayaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Pelanggan\ReviewController;
use Illuminate\Support\Facades\Route;

// Home page route
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home.index');

// About Us page route (redirected to lapango.info)
Route::get('/tentang-kami', function () {
    return redirect()->route('lapango.info');
})->name('tentang.index');

// Lapango Info page route
Route::get('/lapango-info', [HomeController::class, 'lapangoInfo'])->name('lapango.info');

// Terms & Conditions page route
Route::get('/syarat-ketentuan', [HomeController::class, 'terms'])->name('syarat.index');

// Articles page route
// Route::get('/articles', [HomeController::class, 'articles'])->name('articles.index');

// Lapangan page route
Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan.index');
Route::get('/lapangan/{lapangan}', [BookingController::class, 'showLapangan'])->name('lapangan.show');
Route::get('/venue/owner/{owner}', [App\Http\Controllers\UserOwnerController::class, 'show'])->name('venue.owner.show');

// Search route
Route::get('/lapangan/cari', [LapanganController::class, 'search'])->name('lapangan.search');

// Route untuk menampilkan semua lapangan pilihan
Route::get('/lapangan-pilihan', [HomeController::class, 'allFeaturedLapangans'])->name('lapangan.featured.index');

// API for available time slots
Route::get('/api/lapangan/{lapangan}/available-time-slots', [BookingController::class, 'getAvailableTimeSlots'])->name('api.lapangan.availableTimeSlots');

// Jadwal page route
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');

// AJAX route for filtering lapangan
Route::get('/ajax/lapangan', [HomeController::class, 'filter'])->name('ajax.lapangan.filter');

// Booking routes (protected by auth middleware for 'pelanggan' role)
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
    Route::post('/booking/checkout/resume', [BookingController::class, 'resumeCheckout'])->name('booking.resumeCheckout');
    Route::get('/booking/checkout/resume-draft', [BookingController::class, 'resumeDraft'])->name('booking.resumeDraft');
    Route::post('/booking/checkout/cancel-draft', [BookingController::class, 'cancelDraft'])->name('booking.cancelDraft');
    Route::get('/booking/checkout/cancel', [BookingController::class, 'cancelCheckout'])->name('booking.cancelCheckout');
    Route::get('/booking/success', [BookingController::class, 'success'])->name('booking.success');
    Route::get('/booking/saya', [BookingController::class, 'myBooking'])->name('booking.myBooking');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::get('/booking/{booking}/invoice', [BookingController::class, 'showInvoice'])->name('booking.invoice');

    // Tambahkan rute untuk simulasi pembayaran
    Route::get('/payment/simulate/{methodCode}', [\App\Http\Controllers\PaymentSimulationController::class, 'show'])->name('payment.simulate');

    // New routes for booking payment and cancellation
    Route::get('/booking/{booking}/pay', [BookingController::class, 'pay'])->name('booking.pay');
    Route::post('/booking/{booking}/pay-offline', [BookingController::class, 'payOffline'])->name('booking.pay_offline');
    Route::delete('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::get('/booking/{booking}/cancel-direct', [BookingController::class, 'cancel'])->name('booking.cancelGet');

    // Pembayaran Routes for Pelanggan
    Route::get('/booking/{booking}/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/booking/{booking}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/booking/{booking}/pembayaran/full-online', [PembayaranController::class, 'createFullOnlinePayment'])->name('pembayaran.createFullOnline');

    // Midtrans Payment Routes
    // Menggunakan parameter {booking} dan nama rute yang spesifik untuk Midtrans
    Route::post('/midtrans-payment/{booking}/snap-token', [\App\Http\Controllers\MidtransController::class, 'createSnapToken'])->name('midtrans.createSnapToken');
    Route::post('/midtrans-payment/check-status/{booking}', [\App\Http\Controllers\MidtransController::class, 'checkStatus'])->name('midtrans.checkStatus');
    // Rute untuk Midtrans Notification (Webhook)
    // Rute untuk menangani callback pembayaran Midtrans
    // Route::post('/payment/callback', [\App\Http\Controllers\MidtransController::class, 'notification'])->name('midtrans.callback'); // Baris ini telah dipindahkan ke routes/api.php

    // Review Route
    Route::post('/lapangan/{lapangan}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// Breeze-generated dashboard route
Route::get('/dashboard', function () {
    return view('pelanggan.dashboard');
})->middleware(['auth', 'verified', 'role:pelanggan'])->name('dashboard');

// Breeze-generated profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Login Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminLoginController::class, 'showAdminLoginForm'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'adminLogin']);
    });
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});

// Admin protected routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    // OWNER MANAGEMENT ROUTES
    Route::get('/owners', [OwnerController::class, 'index'])->name('owners.index');
    Route::get('/owners/export', [OwnerController::class, 'export'])->name('owners.export');
    Route::get('/owners/create', [OwnerController::class, 'create'])->name('owners.create');
    Route::post('/owners', [OwnerController::class, 'store'])->name('owners.store');
    Route::get('/owners/{owner}', [OwnerController::class, 'show'])->name('owners.show');
    Route::put('/owners/{owner}', [OwnerController::class, 'update'])->name('owners.update');
    Route::delete('/owners/{owner}', [OwnerController::class, 'destroy'])->name('owners.destroy');
    Route::post('/owners/{owner}/toggle-status', [OwnerController::class, 'toggleStatus'])->name('owners.toggle-status');
    Route::post('/owners/bulk-actions', [OwnerController::class, 'bulkActions'])->name('owners.bulk-actions');

    // MANAJEMEN USER
    Route::resource('/users', AdminUserController::class);
    Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Route::get('/fields/pending', [AdminFieldController::class, 'pending'])->name('fields.pending');
    // Route::get('/fields/verified', [AdminFieldController::class, 'verified'])->name('fields.verified');
    // Route::get('/fields/rejected', [AdminFieldController::class, 'rejected'])->name('fields.rejected');
    // Route::get('/fields/{field}/detail', [AdminFieldController::class, 'show'])->name('fields.show');
    // Route::post('/fields/{field}/approve', [AdminFieldController::class, 'approve'])->name('fields.approve');
    // Route::post('/fields/{field}/reject', [AdminFieldController::class, 'reject'])->name('fields.reject');

    // MANAJEMEN LAPANGAN (BARU & BERSIH)
    Route::get('/verifikasi-lapangan', [AdminLapanganController::class, 'index'])->name('lapangan.index');
    Route::post('/lapangan/{lapangan}/status', [AdminLapanganController::class, 'updateStatus'])->name('lapangan.updateStatus');
    Route::get('/lapangan/{lapangan}', [AdminLapanganController::class, 'show'])->name('lapangan.show');
    Route::get('/lapangan/{lapangan}/edit', [AdminLapanganController::class, 'edit'])->name('lapangan.edit');
    Route::put('/lapangan/{lapangan}', [AdminLapanganController::class, 'update'])->name('lapangan.update');
    Route::delete('/lapangan/{lapangan}', [AdminLapanganController::class, 'destroy'])->name('lapangan.destroy');
    Route::post('/lapangan/{lapangan}/toggle-is-pilihan', [AdminLapanganController::class, 'toggleIsPilihan'])->name('lapangan.toggle-is-pilihan');

    // Update catatan admin
    Route::post('/lapangan/{lapangan}/admin-note', [AdminLapanganController::class, 'updateAdminNote'])->name('lapangan.updateAdminNote');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index'); // Summary per Owner
    Route::get('/bookings/transactions', [AdminBookingController::class, 'transactions'])->name('bookings.transactions'); // List of all transactions
    // Route::post('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('pembayaran.index'); // Placeholder
    // Route::post('/pembayaran/{pembayaran}/verify', [AdminPaymentController::class, 'verify'])->name('pembayaran.verify');
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index'); // Placeholder
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    // Activity History
    Route::get('/activities', [\App\Http\Controllers\Admin\ActivityController::class, 'index'])->name('activities.index');
});

Route::prefix('owner')->name('owner.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [OwnerLoginController::class, 'showOwnerLoginForm'])->name('login');
        Route::post('/login', [OwnerLoginController::class, 'ownerLogin']);
    });

    // Owner protected routes
    Route::middleware(['auth', 'role:owner'])->group(function () {
        Route::get('/profile', [OwnerProfileController::class, 'edit'])->name('profile.edit');
        Route::get('/activities', [\App\Http\Controllers\Owner\ActivityController::class, 'index'])->name('activities.index');
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

        // Jadwal Routes for Owner
        Route::resource('/jadwal', \App\Http\Controllers\Owner\JadwalController::class);
        Route::post('/jadwal/rutin', [\App\Http\Controllers\Owner\JadwalController::class, 'storeRutin'])->name('jadwal.storeRutin');
        Route::post('/jadwal/override', [\App\Http\Controllers\Owner\JadwalController::class, 'storeOverride'])->name('jadwal.storeOverride');

        // Rute baru untuk mengedit dan memperbarui jenis jadwal tertentu
        Route::get('/jadwal/rutin/{id}/edit', [\App\Http\Controllers\Owner\JadwalController::class, 'editRutin'])->name('jadwal.editRutin');
        Route::put('/jadwal/rutin/{id}', [\App\Http\Controllers\Owner\JadwalController::class, 'updateRutin'])->name('jadwal.updateRutin');
        Route::get('/jadwal/override/{id}/edit', [\App\Http\Controllers\Owner\JadwalController::class, 'editOverride'])->name('jadwal.editOverride');
        Route::put('/jadwal/override/{id}', [\App\Http\Controllers\Owner\JadwalController::class, 'updateOverride'])->name('jadwal.updateOverride');

        Route::delete('/jadwal/rutin/{id}', [\App\Http\Controllers\Owner\JadwalController::class, 'destroyRutin'])->name('jadwal.destroyRutin');
        Route::delete('/jadwal/override/{id}', [\App\Http\Controllers\Owner\JadwalController::class, 'destroyOverride'])->name('jadwal.destroyOverride');


        // Lapangan Routes for Owner
        Route::get('/lapangan/{lapangan}/offline-booking', [OwnerLapanganController::class, 'offlineBooking'])->name('lapangan.offlineBooking');
        Route::resource('/lapangan', OwnerLapanganController::class);

        // Booking Routes for Owner
        Route::get('/bookings', [\App\Http\Controllers\Owner\BookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings/store-offline', [\App\Http\Controllers\Owner\BookingController::class, 'storeOffline'])->name('bookings.storeOffline');
        Route::get('/bookings/{booking}', [\App\Http\Controllers\Owner\BookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/confirm', [\App\Http\Controllers\Owner\BookingController::class, 'confirm'])->name('bookings.confirm');
        Route::post('/bookings/{booking}/reject', [\App\Http\Controllers\Owner\BookingController::class, 'reject'])->name('bookings.reject');
        Route::post('/bookings/{booking}/confirm-offline-payment', [\App\Http\Controllers\Owner\BookingController::class, 'confirmOfflinePayment'])->name('bookings.confirmOfflinePayment');
        Route::post('/bookings/{booking}/cancel-refund', [\App\Http\Controllers\Owner\BookingController::class, 'cancelAndRefund'])->name('bookings.cancel-refund');
        Route::post('/bookings/{booking}/complete-refund', [\App\Http\Controllers\Owner\BookingController::class, 'completeRefund'])->name('bookings.complete-refund');
        Route::post('/bookings/{booking}/mark-completed', [\App\Http\Controllers\Owner\BookingController::class, 'markAsCompleted'])->name('bookings.mark-completed');

        // Route for Owner Keuangan
        Route::get('/keuangan', [\App\Http\Controllers\Owner\OwnerKeuanganController::class, 'index'])->name('keuangan.index');

        // Laporan Routes for Owner
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [OwnerLaporanController::class, 'index'])->name('index');
            Route::get('/pdf', [OwnerLaporanController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/excel', [OwnerLaporanController::class, 'exportExcel'])->name('export.excel');
        });

        Route::patch('/lapangan/{lapangan}/toggle-status', [OwnerLapanganController::class, 'toggleStatus'])->name('lapangan.toggleStatus');
        Route::post('/lapangan/{lapangan}/ajukan-verifikasi', [OwnerLapanganController::class, 'ajukanVerifikasi'])->name('lapangan.ajukanVerifikasi');

        // Dynamic Pricing (Harga Khusus)
        Route::get('/harga-khusus', [HargaKhususController::class, 'index'])->name('harga-khusus.index');
        Route::post('/harga-khusus', [HargaKhususController::class, 'store'])->name('harga-khusus.store');
        Route::patch('/harga-khusus/{hargaKhusus}/toggle', [HargaKhususController::class, 'toggle'])->name('harga-khusus.toggle');
        Route::delete('/harga-khusus/{hargaKhusus}', [HargaKhususController::class, 'destroy'])->name('harga-khusus.destroy');

        // Review Management Routes
        Route::get('/reviews', [\App\Http\Controllers\Owner\ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{review}/reply', [\App\Http\Controllers\Owner\ReviewController::class, 'reply'])->name('reviews.reply');
    });
});

// Include Breeze's auth routes

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-as-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::delete('/notifications/{notification}', [App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
});

require __DIR__.'/auth.php';
