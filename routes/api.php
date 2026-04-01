<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobController;
use App\Http\Controllers\Api\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Jobs
    Route::post('/jobs', [JobController::class, 'store']);       // employer
    Route::put('/jobs/{job}', [JobController::class, 'update']); // employer
    Route::delete('/jobs/{job}', [JobController::class, 'destroy']); // employer

    // Applications
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'apply']); // candidate
    Route::get('/my-applications', [ApplicationController::class, 'myApplications']);
});

Route::get('/jobs', [JobController::class, 'index']);
Route::get('/jobs/{job}', [JobController::class, 'show']);
