<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PartnerApprovalController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VenueApprovalController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\CustomerRegisterController;
use App\Http\Controllers\Auth\PartnerOnboardingController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Partner\BookingController as PartnerBookingController;
use App\Http\Controllers\Partner\CourtBlockController as PartnerCourtBlockController;
use App\Http\Controllers\Partner\CourtController as PartnerCourtController;
use App\Http\Controllers\Partner\DashboardController as PartnerDashboardController;
use App\Http\Controllers\Partner\GymPackageController as PartnerGymPackageController;
use App\Http\Controllers\Partner\OperatingHourController as PartnerOperatingHourController;
use App\Http\Controllers\Partner\PaymentAccountController as PartnerPaymentAccountController;
use App\Http\Controllers\Partner\ReportController as PartnerReportController;
use App\Http\Controllers\Partner\VenueController as PartnerVenueController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\Public\VenueController as PublicVenueController;
use Illuminate\Support\Facades\Route;

// Public pages (accessible by guests & authenticated users)
Route::get('/', [PublicVenueController::class, 'home'])->name('home');
Route::view('/design-system', 'pages.design-system')->name('design-system');

Route::get('/venues', [PublicVenueController::class, 'index'])->name('venues.index');
Route::get('/venues/{slug}', [PublicVenueController::class, 'show'])->name('venues.show');
Route::get('/venues/{slug}/availability', [PublicVenueController::class, 'availability'])->name('venues.availability');

Route::view('/cara-kerja', 'pages.how-it-works')->name('how-it-works');
Route::view('/mitra', 'pages.partner-landing')->name('partner-landing');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/login/mitra', [AuthenticatedSessionController::class, 'createPartner'])->name('login.partner');
    Route::post('/login/mitra', [AuthenticatedSessionController::class, 'store'])->name('login.partner.store');

    Route::get('/register', [CustomerRegisterController::class, 'create'])->name('register');
    Route::post('/register', [CustomerRegisterController::class, 'store'])->name('register.store');

    Route::get('/register/mitra', [PartnerOnboardingController::class, 'create'])->name('register.partner');
    Route::post('/register/mitra', [PartnerOnboardingController::class, 'store'])->name('register.partner.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/payments/{payment}/proof', [PaymentProofController::class, 'show'])
    ->middleware('auth')
    ->name('payments.proof');

// Customer Dashboard (protected by auth + role:customer)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [CustomerDashboardController::class, 'overview'])->name('overview');
    Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings');
    Route::get('/bookings/{code}', [CustomerBookingController::class, 'show'])->name('bookings.show');

    Route::post('/bookings', [CustomerBookingController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('bookings.store');
    Route::post('/bookings/{code}/cancel', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{code}/payment-proof', [CustomerPaymentController::class, 'store'])->name('bookings.payment-proof.store');

    Route::get('/profile', [CustomerProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [CustomerProfileController::class, 'update'])->name('profile.update');
});

// Partner Dashboard (protected by auth + role:partner; operational features require partner.approved)
Route::middleware(['auth', 'role:partner'])->prefix('partner')->name('partner.')->group(function () {
    Route::get('/', [PartnerDashboardController::class, 'index'])->name('overview');

    Route::middleware('partner.approved')->group(function () {
        Route::get('/venues', [PartnerVenueController::class, 'index'])->name('venues');
        Route::post('/venues', [PartnerVenueController::class, 'store'])->name('venues.store');
        Route::get('/venues/{venue}', [PartnerVenueController::class, 'show'])->name('venues.show');
        Route::put('/venues/{venue}', [PartnerVenueController::class, 'update'])->name('venues.update');
        Route::post('/venues/{venue}/images', [PartnerVenueController::class, 'storeImages'])->name('venues.images.store');
        Route::delete('/venues/{venue}/images/{image}', [PartnerVenueController::class, 'destroyImage'])->name('venues.images.destroy');

        Route::get('/courts', [PartnerCourtController::class, 'index'])->name('courts');
        Route::get('/venues/{venue}/courts/{court}', [PartnerCourtController::class, 'show'])->name('venues.courts.show');
        Route::post('/venues/{venue}/courts', [PartnerCourtController::class, 'store'])->name('venues.courts.store');
        Route::put('/venues/{venue}/courts/{court}', [PartnerCourtController::class, 'update'])->name('venues.courts.update');
        Route::delete('/venues/{venue}/courts/{court}', [PartnerCourtController::class, 'destroy'])->name('venues.courts.destroy');

        Route::post('/venues/{venue}/gym-packages', [PartnerGymPackageController::class, 'store'])->name('venues.gym-packages.store');
        Route::put('/venues/{venue}/gym-packages/{package}', [PartnerGymPackageController::class, 'update'])->name('venues.gym-packages.update');
        Route::delete('/venues/{venue}/gym-packages/{package}', [PartnerGymPackageController::class, 'destroy'])->name('venues.gym-packages.destroy');

        Route::get('/schedules', [PartnerOperatingHourController::class, 'index'])->name('schedules');
        Route::put('/venues/{venue}/operating-hours', [PartnerOperatingHourController::class, 'update'])->name('venues.operating-hours.update');

        Route::post('/venues/{venue}/court-blocks', [PartnerCourtBlockController::class, 'store'])->name('venues.court-blocks.store');
        Route::put('/venues/{venue}/court-blocks/{courtBlock}', [PartnerCourtBlockController::class, 'update'])->name('venues.court-blocks.update');
        Route::delete('/venues/{venue}/court-blocks/{courtBlock}', [PartnerCourtBlockController::class, 'destroy'])->name('venues.court-blocks.destroy');

        Route::get('/bookings', [PartnerBookingController::class, 'index'])->name('bookings');

        Route::get('/payment', [PartnerPaymentAccountController::class, 'index'])->name('payment');
        Route::post('/venues/{venue}/payment-accounts', [PartnerPaymentAccountController::class, 'store'])->name('venues.payment-accounts.store');
        Route::put('/venues/{venue}/payment-accounts/{paymentAccount}', [PartnerPaymentAccountController::class, 'update'])->name('venues.payment-accounts.update');
        Route::delete('/venues/{venue}/payment-accounts/{paymentAccount}', [PartnerPaymentAccountController::class, 'destroy'])->name('venues.payment-accounts.destroy');

        Route::get('/reports', [PartnerReportController::class, 'index'])->name('reports');
    });
});

// Super Admin Dashboard (protected by auth + role:super_admin)
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('overview');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

    Route::get('/partners', [PartnerApprovalController::class, 'index'])->name('partners');
    Route::post('/partners/{partnerProfile}/approve', [PartnerApprovalController::class, 'approve'])->name('partners.approve');
    Route::post('/partners/{partnerProfile}/reject', [PartnerApprovalController::class, 'reject'])->name('partners.reject');

    Route::get('/venues', [VenueApprovalController::class, 'index'])->name('venues');
    Route::post('/venues/{venue}/approve', [VenueApprovalController::class, 'approve'])->name('venues.approve');
    Route::post('/venues/{venue}/reject', [VenueApprovalController::class, 'reject'])->name('venues.reject');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings');
    Route::get('/payments', [PaymentVerificationController::class, 'index'])->name('payments');
    Route::post('/payments/{payment}/approve', [PaymentVerificationController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{payment}/reject', [PaymentVerificationController::class, 'reject'])->name('payments.reject');
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports');
});
