<?php

use App\Http\Controllers\PengumpulanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskAnalysisController;
use Symfony\Component\HttpKernel\Profiler\Profile;
use App\Http\Controllers\GoogleController;

Route::middleware('throttle:5,1')->group(function() {
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register',[AuthController::class, 'register']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/update', [ProfileController::class, 'update']);
    Route::post('/User', [ProfileController::class, 'googleLogin']);
});
Route::post('/analyze-task', [TaskAnalysisController::class, 'analyzeTask']);


Route::middleware('auth:sanctum')->group(function() {
Route::post('/Pengumpulan', [PengumpulanController::class, 'store']);
});
Route::post('/google-login', [GoogleController::class, 'googleLogin']);
