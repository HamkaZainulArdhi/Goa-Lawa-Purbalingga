<?php

use Illuminate\Support\Facades\Route;
use Modules\Ticketing\Http\Controllers\Public\BookingController;
use Modules\Ticketing\Http\Controllers\Public\ProductController;

Route::middleware('web')->group(function (): void {
    Route::get('/tickets', [ProductController::class, 'index'])
        ->name('ticketing.products.index');

    Route::get('/tickets/{product:slug}', [ProductController::class, 'show'])
        ->name('ticketing.products.show');

    Route::post('/bookings', [BookingController::class, 'store'])
        ->middleware('throttle:ticketing-bookings')
        ->name('ticketing.bookings.store');

    Route::get('/booking/{token}', [BookingController::class, 'show'])
        ->name('ticketing.bookings.show');

    Route::get('/booking/{token}/status', [BookingController::class, 'status'])
        ->name('ticketing.bookings.status');

    Route::get('/booking/{token}/qris', [BookingController::class, 'qris'])
        ->name('ticketing.bookings.qris');

    Route::get('/booking/{token}/tickets/{ticket}/qr', [BookingController::class, 'qr'])
        ->name('ticketing.bookings.ticket.qr');

    Route::get('/booking/{token}/pdf', [BookingController::class, 'pdf'])
        ->name('ticketing.bookings.pdf');

    Route::redirect('/signin', '/admin/login')
        ->name('ticketing.signin');
});
