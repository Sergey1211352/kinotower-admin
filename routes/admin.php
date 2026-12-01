<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth:admin')->group(function () {
    Route::get('/', [AuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Страны (без неиспользуемого show)
    Route::resource('countries', CountryController::class)
        ->except(['show'])
        ->names('admin.countries');

    // Жанры / Категории (без неиспользуемого show)
    Route::resource('categories', CategoryController::class)
        ->except(['show'])
        ->names('admin.categories');

    // Фильмы
    Route::resource('films', FilmController::class)
        ->names('admin.films');

    // Жанры выбранного фильма
    Route::resource('films/{film}/categories', CategoryFilmController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->parameters(['categories' => 'category'])
        ->names('admin.films.categories');

    // Пользователи (включая просмотр и восстановление удалённых)
    Route::resource('users', UserController::class)
        ->only(['index', 'destroy'])
        ->names('admin.users');
    Route::post('users/{id}/restore', [UserController::class, 'restore'])
        ->name('admin.users.restore');

    // Отзывы к фильмам (все и по конкретному фильму, одобрение в approved, удаление)
    Route::get('reviews', [ReviewFilmController::class, 'index'])->name('admin.reviews.index');
    Route::get('films/{film}/reviews', [ReviewFilmController::class, 'index'])->name('admin.films.reviews.index');
    Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('admin.reviews.approved');
    Route::delete('reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('admin.reviews.destroy');

    // Рейтинг к фильмам (все оценки и оценки выбранного фильма, удаление)
    Route::get('ratings', [RatingFilmController::class, 'index'])->name('admin.ratings.index');
    Route::get('films/{film}/ratings', [RatingFilmController::class, 'index'])->name('admin.films.ratings.index');
    Route::delete('ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('admin.ratings.destroy');
});