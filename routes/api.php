<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\ListenerController;
use App\Http\Controllers\Api\TrackController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',[AuthController::class, 'login']);

Route::get('/tracks', [TrackController::class, 'index']);
Route::get('/tracks/{track}', [TrackController::class, 'show']);

Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/{genre:slug}', [GenreController::class, 'show']);

Route::get('/listeners', [ListenerController::class, 'index']);
Route::get('/listeners/{listener}', [ListenerController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/tracks',[TrackController::class, 'store']);
    Route::patch('/tracks/{track}', [TrackController::class, 'update']);
    Route::delete('/tracks/{track}', [TrackController::class, 'destroy']);

    Route::post('/genres', [GenreController::class, 'store']);
    Route::patch('/genres/{genre:slug}', [GenreController::class, 'update']);
    Route::delete('/genres/{genre:slug}', [GenreController::class, 'destroy']);
});
