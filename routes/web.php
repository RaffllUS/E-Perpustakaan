<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// Route resource untuk menangani semua request CRUD ke /kelolaAdmin
Route::resource('kelolaAdmin', AdminController::class)->parameters(['kelolaAdmin' => 'admin']);