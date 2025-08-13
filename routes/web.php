<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Guest routes
Route::middleware('guest-cookie')->group(function () {
    Route::get("/login-page", [AuthController::class, "loginPage"]);
    Route::get("/register-page", [AuthController::class, "registerPage"]);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Logged-in user routes
Route::middleware("user-cookie")->group(function () {
    Route::get("/dashboard", [DashboardController::class, "dashboard"]);
    Route::post("/logout", [AuthController::class, "logout"]);
});
