<?php

use App\Domains\Auth\Controllers\V1\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);