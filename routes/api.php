<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ScanController;
use App\Http\Controllers\API\VisitorController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {

    Route::post('/scan', [ScanController::class, 'scan']);

    Route::get('/my-passes', [VisitorController::class, 'myPasses']);

    Route::post('/visitor-pass', [VisitorController::class, 'store']);
});
