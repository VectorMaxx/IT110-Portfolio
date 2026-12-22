<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Public portfolio: anyone can open it.
Route::get('/', PortfolioController::class)->name('home');

// Signed-in users only.
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Manage Projects: only the portfolio owner.
    Route::resource('projects', ProjectController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('can:manage-projects');
});

require __DIR__.'/settings.php';
