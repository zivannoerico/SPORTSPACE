<?php

use Illuminate\Support\Facades\Route;

$sample = static fn () => require resource_path('data/sample.php');

// Public pages
Route::view('/', 'pages.home')->name('home');
Route::view('/design-system', 'pages.design-system')->name('design-system');

Route::get('/venues', function () use ($sample) {
    $data = $sample();
    return view('pages.venues.index', [
        'sports' => $data['sports'],
        'venues' => $data['venues'],
        'cities' => $data['cities'],
    ]);
})->name('venues.index');

Route::get('/venues/{slug}', function (string $slug) use ($sample) {
    $data = $sample();
    $venue = collect($data['venues'])->firstWhere('slug', $slug) ?? $data['venues'][0];
    $related = collect($data['venues'])->where('slug', '!=', $venue['slug'])->take(3)->values()->all();
    $reviews = $data['venueReviews'][$venue['sport']] ?? $data['venueReviews']['futsal'];
    return view('pages.venues.show', [
        'venue' => $venue,
        'sports' => $data['sports'],
        'related' => $related,
        'reviews' => $reviews,
    ]);
})->name('venues.show');

Route::view('/cara-kerja', 'pages.how-it-works')->name('how-it-works');
Route::view('/mitra', 'pages.partner-landing')->name('partner-landing');

// Auth pages (frontend UI only)
Route::view('/login', 'pages.auth.login')->name('login');
Route::view('/login/mitra', 'pages.auth.login-partner')->name('login.partner');
Route::view('/register', 'pages.auth.register')->name('register');
Route::view('/register/mitra', 'pages.auth.register-partner')->name('register.partner');

// Customer Dashboard (frontend UI only)
Route::prefix('customer')->name('customer.')->group(function () use ($sample) {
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

// Partner Dashboard (frontend UI only)
Route::prefix('partner')->name('partner.')->group(function () {
    Route::view('/', 'pages.partner.overview')->name('overview');
    Route::view('/venues', 'pages.partner.venues')->name('venues');
    Route::view('/courts', 'pages.partner.courts')->name('courts');
    Route::view('/schedules', 'pages.partner.schedules')->name('schedules');
    Route::view('/bookings', 'pages.partner.bookings')->name('bookings');
    Route::view('/payment', 'pages.partner.payment')->name('payment');
    Route::view('/reports', 'pages.partner.reports')->name('reports');
});

// Super Admin Dashboard (frontend UI only)
Route::prefix('admin')->name('admin.')->group(function () use ($sample) {
    Route::view('/', 'pages.admin.overview')->name('overview');
    Route::view('/users', 'pages.admin.users')->name('users');
    Route::view('/partners', 'pages.admin.partner-approvals')->name('partners');
    Route::view('/venues', 'pages.admin.venue-approvals')->name('venues');
    Route::get('/bookings', function () use ($sample) {
        $data = $sample();
        return view('pages.admin.bookings', ['bookings' => $data['customerBookings'], 'sports' => $data['sports']]);
    })->name('bookings');
    Route::view('/payments', 'pages.admin.payments')->name('payments');
    Route::view('/reports', 'pages.admin.reports')->name('reports');
});
