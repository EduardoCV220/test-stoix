<?php

use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tasks', [\App\Http\Controllers\TaskController::class, 'index']);
    Route::post('/create-task', [\App\Http\Controllers\TaskController::class, 'store']);
    Route::put('/update-task/{id}', [\App\Http\Controllers\TaskController::class, 'update']);
    Route::delete('/delete-task/{id}', [\App\Http\Controllers\TaskController::class, 'destroy']);
    Route::get('/task/{id}', [\App\Http\Controllers\TaskController::class, 'show']);
    Route::put('/task/{id}/complete', [\App\Http\Controllers\TaskController::class, 'markAsCompleted']);
});
