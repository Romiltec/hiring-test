<?php

use App\Http\Controllers\Api\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Public\ExamController as PublicExamController;
use App\Http\Controllers\Api\Supervisor\UserExamController as SupervisorUserExamController;
use App\Http\Controllers\Api\User\ExamController as UserExamController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/exams', [PublicExamController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // User routes
    Route::get('/user/exams', [UserExamController::class, 'index']);

    // Admin routes
    Route::middleware('role:admin')->group(function () {
        Route::post('/admin/exams', [AdminExamController::class, 'store']);
    });

    // Supervisor routes
    Route::middleware('role:supervisor')->group(function () {
        Route::post('/supervisor/users/{user}/exams/{exam}/vote', [SupervisorUserExamController::class, 'assignVote']);
    });
});
