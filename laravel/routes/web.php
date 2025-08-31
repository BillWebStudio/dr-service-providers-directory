<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\ServiceProvidersController;


Route::get('/', [ServiceProvidersController::class, 'index'])->name('home');
Route::get('/profile/{id}', [ServiceProvidersController::class, 'profile'])->name('profile');


/*
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
*/
