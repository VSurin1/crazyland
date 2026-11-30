<?php

use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\HomePage\HomePageController;
use App\Http\Middleware\SetAccountLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/home', [HomePageController::class, 'show']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware([SetAccountLocale::class, 'web'])->prefix('account')->controller(AccountController::class)->group(function () {
    Route::get('/', 'show');
    Route::post('/register', 'register')->middleware('throttle:6,1,account-register');
    Route::post('/login', 'login')->middleware('throttle:12,1,account-login');
    Route::post('/logout', 'logout');
    Route::post('/forgot-password', 'sendPasswordResetLink')->middleware('throttle:6,1,account-forgot-password');
    Route::post('/reset-password', 'resetPassword')->middleware('throttle:12,1,account-reset-password');
});
