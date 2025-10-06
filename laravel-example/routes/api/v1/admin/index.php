<?php

use Illuminate\Support\Facades\Route;

Route::namespace('Admin')
    ->prefix('admin')
    ->group(function() {
    require __DIR__ . '/auth.php';

    Route::middleware(['role:super_admin'])->group(function() {
        require __DIR__ . '/car.php';
        require __DIR__ . '/profile.php';
    });
});