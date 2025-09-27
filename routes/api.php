<?php

use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::controller(RegisterController::class)->group(function () {
    Route::post('/register', 'register');

    Route::get('/login/check', 'loginCheck')->middleware('auth:sanctum');
    Route::post('/login', 'login');

    Route::post('/logout', 'logout')->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('tasks', TaskController::class);
});
