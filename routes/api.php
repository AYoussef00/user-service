<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// User Registration Routes
Route::prefix('users')->group(function () {
    // Register a new user
    Route::post('/register', [AuthController::class, 'register']);

    // Login user
    Route::post('/login', [AuthController::class, 'login']);

    // Logout user
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

    // Get user profile
    Route::get('/profile', [AuthController::class, 'profile'])->middleware('auth:api');

    // Update user profile
    Route::put('/profile', [AuthController::class, 'updateProfile'])->middleware('auth:api');

    // Change password
    Route::put('/change-password', [AuthController::class, 'changePassword'])->middleware('auth:api');
});
