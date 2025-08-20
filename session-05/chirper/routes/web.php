<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\ChirpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StaticPageController::class, 'home'])
    ->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])
        ->name('dashboard');
});

Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])
            ->name('index');

        Route::get('users', [AdminController::class, 'users'])->name('users');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Create a new route to http://DOMAIN/chirps
// The route will only allow GET and CREATE HTTP methods
// All methods: GET POST PUT PATCH DELETE HTTP
// GET          --> index, show, add, edit (pages)
// POST         --> create (inserts a new record)
// PUT/PATCH    --> update (does the changes)
// DELETE       --> destroy (deletes the record)
Route::resource('chirps', ChirpController::class)
    ->only(['index', 'store', 'show'])
    ->middleware(['auth']); // , 'verified'

require __DIR__.'/auth.php';
