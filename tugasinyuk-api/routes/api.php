<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PersonalTaskController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\ProfileController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Auth Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Protected Routes (Harus Login)
Route::middleware('auth:sanctum')->group(function () {
    
    // User Profile
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/profile', [ProfileController::class, 'update']);

    // --- 1. PERSONAL TASK (Tugas Pribadi) ---
    Route::get('/personal-tasks', [PersonalTaskController::class, 'index']);
    Route::post('/personal-tasks', [PersonalTaskController::class, 'store']);
    Route::put('/personal-tasks/{task}', [PersonalTaskController::class, 'update']);
    Route::put('/tasks/{task}/status', [App\Http\Controllers\Api\TaskController::class, 'updateStatus']);

    // ... route tasks yang lama ...
    Route::get('/tasks/{task}/details', [TaskController::class, 'showDetails']);
    Route::post('/tasks/{task}/submit', [TaskController::class, 'submitWork']);
    Route::delete('/tasks/{task}/submit', [TaskController::class, 'cancelSubmission']);
    Route::get('/tasks/{task}/comments', [TaskController::class, 'getComments']);
    Route::post('/tasks/{task}/comments', [TaskController::class, 'storeComment']);

// Detail Tugas Lengkap (termasuk chat & submission saya)
    Route::get('/tasks/{task}/details', [App\Http\Controllers\Api\TaskController::class, 'showDetails']);
    // Batalkan Pengumpulan
    Route::delete('/tasks/{task}/submit', [App\Http\Controllers\Api\TaskController::class, 'cancelSubmission']);

// Chatting
    Route::get('/tasks/{task}/comments', [App\Http\Controllers\Api\TaskController::class, 'getComments']);
    Route::post('/tasks/{task}/comments', [App\Http\Controllers\Api\TaskController::class, 'storeComment']);

// Submit Tugas (Pengumpulan)
    Route::post('/tasks/{task}/submit', [App\Http\Controllers\Api\TaskController::class, 'submitWork']);

    // --- 2. ROOM / KELAS (Manajemen Ruang) ---
    Route::get('/rooms', [RoomController::class, 'index']);      // List Ruang
    Route::post('/rooms', [RoomController::class, 'store']);     // Buat Ruang
    Route::post('/rooms/join', [RoomController::class, 'join']); // Gabung Ruang

    // --- 3. FITUR KANBAN & DETAIL RUANG (BARU - MENGATASI 404) ---
    // Mengambil detail ruang (Nama, Kode, Member)
    Route::get('/rooms/{room}', [RoomController::class, 'show']); 
    
    // Mengambil list tugas di dalam ruang
    Route::get('/rooms/{room}/tasks', [RoomController::class, 'tasks']); 
    
    // Membuat tugas baru di dalam ruang
    Route::post('/rooms/{room}/tasks', [RoomController::class, 'storeTask']); 

    // --- 4. TASK UPDATE & DELETE (Untuk Drag & Drop) ---
    // Frontend mengakses /api/tasks/{id}, jadi kita perlu route ini.
    // Kita gunakan PersonalTaskController jika logikanya sama (update status & delete),
    // atau buat TaskController terpisah jika ingin lebih rapi.
    Route::put('/tasks/{task}', [PersonalTaskController::class, 'update']);
    Route::delete('/tasks/{task}', [PersonalTaskController::class, 'destroy']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
});