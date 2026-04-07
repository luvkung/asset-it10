<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;

Route::get('/', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/assets', [AssetController::class, 'index']);

Route::get('/import', [ImportController::class, 'form']);
Route::post('/import', [ImportController::class, 'import']);

Route::middleware('auth.custom')->group(function () {
    
});