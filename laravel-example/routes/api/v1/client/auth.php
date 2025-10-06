<?php

use Illuminate\Support\Facades\Route;

Route::namespace('Auth')->prefix('auth')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::post('/login', 'login');
        Route::post('/logout', 'logout')->middleware(['auth:jwt']);
        Route::post('/refresh', 'refresh');
    });

    Route::controller(PasswordResetController::class)->group(function () {
        Route::post('/password/reset', 'create');
        Route::post('/password/reset/approve', 'approveCode');
        Route::post('/password/reset/confirm', 'reset');
    });

    Route::controller(AuthUserController::class)->middleware(['auth:jwt'])->group(function () {
        Route::get('/user', 'user');
    });

    Route::controller(RegistrationController::class)->group(function () {
        Route::post('/register', 'register');
    });
});
