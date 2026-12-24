<?php

use App\Http\Controllers\AccessLinkController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

Route::get('access/{user}', AccessLinkController::class)->middleware(['guest', 'throttle:20,1'])->name('access-link');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/prototype.php';
