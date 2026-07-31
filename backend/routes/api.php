<?php

use Illuminate\Http\Request;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/upload', [ProfileController::class, 'upload']);
});
Route::get('/sanctum/csrf-cookie', [\Laravel\Sanctum\Http\Controllers\CsrfCookieController::class, 'show']);
Route::apiResource('/users',AuthController::class);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('cars/filter', [CarController::class, 'filter']);
Route::apiResource('cars', CarController::class);
Route::apiResource('reviews', ReviewController::class);
Route::get('filter', [ReviewController::class, 'filter']);
Route::get('/select', [ReviewController::class, 'select']);
Route::get('/divider',[ReviewController::class, 'divider']);
Route::get('myreviews', [ReviewController::class, 'myreviews']);
Route::get('/average-rating', [ReviewController::class, 'averageRatingByCar']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/pending-reviews', [ReviewController::class, 'adminPending']);
    Route::patch('/admin/reviews/{id}/confirm', [ReviewController::class, 'confirm']);
    Route::patch('/admin/reviews/{id}/refuse', [ReviewController::class, 'refuse']);
});
Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
    ->middleware('auth:sanctum');