<?php

use App\Domains\Auth\Controllers\V1\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/validate',[AuthController::class,'validateToken']);

Route::middleware('auth:api')->group(function(){
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/refresh',[AuthController::class,'refresh']);
});