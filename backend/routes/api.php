<?php

use App\Http\Controllers\Api\JobPostingController;
use App\Http\Controllers\Api\PathwiseController;
use Illuminate\Support\Facades\Route;

Route::get('/jobs', [JobPostingController::class, 'index']);
Route::post('/jobs', [JobPostingController::class, 'store']);

Route::get('/pathwise', [PathwiseController::class, 'index']);
Route::post('/pathwise/generate', [PathwiseController::class, 'generate']);
Route::get('/pathwise/{id}', [PathwiseController::class, 'show']);
