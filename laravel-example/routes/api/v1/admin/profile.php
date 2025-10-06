<?php

use Illuminate\Support\Facades\Route;

Route::namespace('Profile')->prefix('profile')->middleware(['auth:sanctum'])->group(function () {
    Route::controller(ProfileReadController::class)->group(function () {
        Route::get('/', 'show');
    });

    Route::controller(ProfileWriteController::class)->group(function () {
        Route::put('/', 'update');
        Route::post('/change-password', 'changePassword');
    });
});
