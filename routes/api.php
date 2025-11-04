<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Authentication Routes
use App\Http\Controllers\Auth\AuthenticatedTokenController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
// use App\Http\Controllers\Auth\VerifyEmailController;
// use App\Http\Controllers\Auth\EmailVerificationNotificationController;

// Resource Controllers
use App\Http\Controllers\ContractController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;

// Authenticated Routes
Route::middleware(['auth:sanctum'])->group(function () {
    // User Route
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Authentication-related Routes
    Route::post('/logout', [AuthenticatedTokenController::class, 'destroy'])
        ->name('logout');

    // Resource Routes
    Route::apiResources([
        'contracts' => ContractController::class,
        'invoices' => InvoiceController::class,
        'merchants' => MerchantController::class,
        'payments' => PaymentController::class,
        'properties' => PropertyController::class,
        'rooms' => RoomController::class,
        'tenants' => TenantController::class,
    ]);
});

// Public Authentication Routes

// Registration
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->name('register');

// Login
Route::post('/login', [AuthenticatedTokenController::class, 'store'])
    ->name('login');

// Password Reset
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->name('password.email');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->name('password.store');

    // Email Verification
    // Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
    //     ->middleware(['signed', 'throttle:6,1'])
    //     ->name('verification.verify');

    // Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
    //     ->middleware('throttle:6,1')
    //     ->name('verification.send');