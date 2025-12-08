<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PersonalTaskController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoomController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    Route::post('/logout', [AuthController::class, 'logout']);

    // PERSONAL TASK
    Route::get('/personal-tasks', [PersonalTaskController::class, 'index']);
    Route::post('/personal-tasks', [PersonalTaskController::class, 'store']);
    Route::put('/personal-tasks/{task}', [PersonalTaskController::class, 'update']);
    Route::delete('/personal-tasks/{task}', [PersonalTaskController::class, 'destroy']);

    // ROOM (KELAS)
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::post('/rooms', [RoomController::class, 'store']);
    Route::post('/rooms/join', [RoomController::class, 'join']);
});
