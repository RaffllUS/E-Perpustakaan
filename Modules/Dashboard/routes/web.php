<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\App\Http\Controllers\DashboardController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('dashboards', DashboardController::class)->names('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
