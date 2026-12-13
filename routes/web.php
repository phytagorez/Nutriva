<?php

use App\Http\Controllers\Admin\OverviewController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

Route::middleware(['auth', 'verified', EnsureUserIsAdmin::class])->group(function () {
    Route::get('dashboard', OverviewController::class)->name('dashboard');
});

require __DIR__.'/settings.php';
