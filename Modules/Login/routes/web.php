<?php

use Illuminate\Support\Facades\Route;
use Modules\Login\App\Http\Controllers\LoginController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('logins', LoginController::class)->names('login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
