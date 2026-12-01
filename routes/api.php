<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CountryController;
use App\Http\Controllers\Api\V1\FilmController;
use App\Http\Controllers\Api\V1\GenderController;
use App\Http\Controllers\Api\V1\RatingController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Открытые эндпоинты
    Route::get('/films', [FilmController::class, 'index']);
    Route::get('/films/{id}', [FilmController::class, 'show']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/countries', [CountryController::class, 'index']);
    Route::get('/genders', [GenderController::class, 'index']);
    Route::get('/films/{film_id}/reviews', [ReviewController::class, 'filmReviews']);

    Route::post('/auth/signup', [AuthController::class, 'signup']);
    Route::post('/auth/signin', [AuthController::class, 'signin']);

    // Закрытые эндпоинты (требуют Bearer-токен)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/signout', [AuthController::class, 'signout']);

        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::put('/users', [UserController::class, 'update']);
        Route::delete('/users', [UserController::class, 'destroy']);

        Route::post('/users/{user_id}/reviews', [ReviewController::class, 'store']);
        Route::get('/users/{user_id}/reviews', [ReviewController::class, 'userReviews']);
        Route::delete('/users/{user_id}/reviews/{id}', [ReviewController::class, 'destroy']);

        Route::post('/users/{user_id}/ratings', [RatingController::class, 'store']);
        Route::get('/users/{user_id}/ratings', [RatingController::class, 'userRatings']);
        Route::delete('/users/{user_id}/ratings/{id}', [RatingController::class, 'destroy']);
    });
});