<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobPostingController;
use App\Http\Controllers\Api\PathwiseController;
use App\Http\Controllers\Api\UserController;
use App\Models\Skill;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user/profile', [UserController::class, 'updateProfile']);

    Route::get('/skills', fn () => Skill::with('classification')->get());

    Route::get('/jobs', [JobPostingController::class, 'index']);
    Route::post('/jobs', [JobPostingController::class, 'store']);

    Route::get('/pathwise', [PathwiseController::class, 'index']);
    Route::post('/pathwise/generate', [PathwiseController::class, 'generate']);
    Route::get('/pathwise/{id}', [PathwiseController::class, 'show']);
    Route::delete('/pathwise/{id}', [PathwiseController::class, 'destroy']);
});
