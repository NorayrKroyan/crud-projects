<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;

Route::get('/projects', [ProjectController::class, 'index']);
Route::post('/projects', [ProjectController::class, 'store']);
Route::put('/projects/{id}', [ProjectController::class, 'update']);
Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);
Route::post('/projects/reorder', [ProjectController::class, 'reorder']);

Route::apiResource('projects', ProjectController::class);
Route::post('projects/reorder', [ProjectController::class, 'reorder']);
