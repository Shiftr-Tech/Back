<?php

use Illuminate\Support\Facades\Route;

Route::namespace('Client')
    ->prefix('client')
    ->group(function() {
    require __DIR__ . '/auth.php';
});