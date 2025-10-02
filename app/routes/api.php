<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tasks', [App\Http\Controllers\TaskController::class, 'index']);
Route::post('/tasks', [App\Http\Controllers\TaskController::class, 'store']);
Route::put('/tasks/{id}/complete', [App\Http\Controllers\TaskController::class, 'complete']);
Route::delete('/tasks/{id}',  [App\Http\Controllers\TaskController::class, 'destroy']);
