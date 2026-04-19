<?php

use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StatsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user',   fn (Request $r) => $r->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/reviews',        [ReviewController::class, 'index']);
    Route::post('/reviews',       [ReviewController::class, 'store']);
    Route::get('/reviews/{review}',    [ReviewController::class, 'show']);
    Route::put('/reviews/{review}',     [ReviewController::class, 'update']);
    Route::patch('/reviews/{review}',   [ReviewController::class, 'update']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

    Route::post('/analyze', [AnalysisController::class, 'analyze']);
    Route::get('/stats',   [StatsController::class, 'index']);
    Route::get('/admin/users', [AdminController::class, 'users']);
});
