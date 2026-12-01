<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth:admin')->group(function () {
    Route::get('/', [AuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::resource('categories', CategoryController::class)->names('admin.categories');
    Route::resource('films', FilmController::class)->names('admin.films');
    Route::resource('countries', CountryController::class)->names('admin.countries');
    Route::resource('users', UserController::class)->names('admin.users');

    Route::get('reviews', [ReviewController::class, 'index'])->name('admin.reviews.index');
    Route::patch('reviews/{review}/toggle-approve', [ReviewController::class, 'toggleApprove'])->name('admin.reviews.toggle-approve');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');
});