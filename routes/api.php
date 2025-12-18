<?php


use App\Http\Controllers\Api\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:api')->group(function () {
    Route::get('/user', [AuthController::class, 'profile']); // ✅ new route 
    Route::post('/logout', [AuthController::class, 'logout']);
});