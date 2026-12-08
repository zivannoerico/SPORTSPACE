<?php

use App\Http\Controllers\Admin\PartnerApprovalController;
use App\Http\Controllers\Admin\VenueApprovalController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\CustomerRegisterController;
use App\Http\Controllers\Auth\PartnerOnboardingController;
use App\Http\Controllers\Partner\CourtBlockController as PartnerCourtBlockController;
use App\Http\Controllers\Partner\CourtController as PartnerCourtController;
use App\Http\Controllers\Partner\DashboardController as PartnerDashboardController;
use App\Http\Controllers\Partner\GymPackageController as PartnerGymPackageController;
use App\Http\Controllers\Partner\OperatingHourController as PartnerOperatingHourController;
use App\Http\Controllers\Partner\PaymentAccountController as PartnerPaymentAccountController;
use App\Http\Controllers\Partner\VenueController as PartnerVenueController;
use App\Http\Controllers\Public\VenueController as PublicVenueController;
use Illuminate\Support\Facades\Route;

$sample = static fn () => require resource_path('data/sample.php');

// Public pages (accessible by guests & authenticated users)
Route::view('/', 'pages.home')->name('home');
Route::view('/design-system', 'pages.design-system')->name('design-system');

Route::get('/venues', [PublicVenueController::class, 'index'])->name('venues.index');
Route::get('/venues/{slug}', [PublicVenueController::class, 'show'])->name('venues.show');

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

// Customer Dashboard (protected by auth + role:customer)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () use ($sample) {
    Route::get('/', function () use ($sample) {
        $data = $sample();
        return view('pages.customer.overview', ['bookings' => $data['customerBookings'], 'sports' => $data['sports']]);
    })->name('overview');

    Route::get('/bookings', function () use ($sample) {
        $data = $sample();
        return view('pages.customer.bookings', ['bookings' => $data['customerBookings'], 'sports' => $data['sports']]);
    })->name('bookings');

    Route::get('/bookings/{code}', function (string $code) use ($sample) {
        $data = $sample();
        $booking = collect($data['customerBookings'])->firstWhere('code', $code) ?? $data['customerBookings'][0];
        return view('pages.customer.booking-detail', ['booking' => $booking, 'sports' => $data['sports']]);
    })->name('bookings.show');

    Route::view('/profile', 'pages.customer.profile')->name('profile');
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

        Route::view('/bookings', 'pages.partner.bookings')->name('bookings');

        Route::get('/payment', [PartnerPaymentAccountController::class, 'index'])->name('payment');
        Route::post('/venues/{venue}/payment-accounts', [PartnerPaymentAccountController::class, 'store'])->name('venues.payment-accounts.store');
        Route::put('/venues/{venue}/payment-accounts/{paymentAccount}', [PartnerPaymentAccountController::class, 'update'])->name('venues.payment-accounts.update');
        Route::delete('/venues/{venue}/payment-accounts/{paymentAccount}', [PartnerPaymentAccountController::class, 'destroy'])->name('venues.payment-accounts.destroy');

        Route::view('/reports', 'pages.partner.reports')->name('reports');
    });
});

// Super Admin Dashboard (protected by auth + role:super_admin)
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () use ($sample) {
    Route::view('/', 'pages.admin.overview')->name('overview');
    Route::view('/users', 'pages.admin.users')->name('users');

    Route::get('/partners', [PartnerApprovalController::class, 'index'])->name('partners');
    Route::post('/partners/{partnerProfile}/approve', [PartnerApprovalController::class, 'approve'])->name('partners.approve');
    Route::post('/partners/{partnerProfile}/reject', [PartnerApprovalController::class, 'reject'])->name('partners.reject');

    Route::get('/venues', [VenueApprovalController::class, 'index'])->name('venues');
    Route::post('/venues/{venue}/approve', [VenueApprovalController::class, 'approve'])->name('venues.approve');
    Route::post('/venues/{venue}/reject', [VenueApprovalController::class, 'reject'])->name('venues.reject');

    Route::get('/bookings', function () use ($sample) {
        $data = $sample();
        return view('pages.admin.bookings', ['bookings' => $data['customerBookings'], 'sports' => $data['sports']]);
    })->name('bookings');
    Route::view('/payments', 'pages.admin.payments')->name('payments');
    Route::view('/reports', 'pages.admin.reports')->name('reports');
});
