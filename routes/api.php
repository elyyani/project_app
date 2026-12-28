<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ScheduleController;
use Illuminate\Support\Facades\Route;

// Auth pelanggan (publik)
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Jadwal & E-Tiket publik
Route::get('/courts', [ScheduleController::class, 'courts']);
Route::get('/schedule', [ScheduleController::class, 'schedule']);
Route::get('/days-summary', [ScheduleController::class, 'daysSummary']);
Route::get('/tickets/{code}', [BookingController::class, 'ticket']);

// Endpoint terproteksi Sanctum (wajib login pelanggan)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/my-bookings', [BookingController::class, 'myBookings']);

    Route::post('/locks/acquire', [BookingController::class, 'acquireLock']);
    Route::post('/locks/release', [BookingController::class, 'releaseLock']);
    Route::post('/bookings/confirm', [BookingController::class, 'confirmPayment']);
});
