<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

// Signed-in users only.
Route::middleware(['auth'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    // Manage Projects: only the portfolio owner.
    Route::resource('projects', ProjectController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('can:manage-projects');
});

require __DIR__.'/settings.php';
