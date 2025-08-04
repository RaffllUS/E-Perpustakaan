<?php

use Illuminate\Support\Facades\Route;
use Modules\Beranda\App\Http\Controllers\BerandaController;

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::resource('berandas', BerandaController::class)->names('beranda');
// });

Route::get('/', [BerandaController::class, 'index'])->name('beranda.index');
