<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;

Route::get('/', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);




Route::middleware('auth.custom')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/assets', [AssetController::class, 'index']);
    Route::get('/assets/{id}', [AssetController::class, 'show']);
    Route::get('/import', [ImportController::class, 'form']);
    Route::post('/import', [ImportController::class, 'import']);
    Route::get('/assets/{id}/edit', [AssetController::class, 'edit']);
    Route::post('/assets/{id}/update', [AssetController::class, 'update']);
    Route::get('/assets/{id}/maintenance', [AssetMaintenanceController::class, 'create']);
    Route::post('/assets/{id}/maintenance', [AssetMaintenanceController::class, 'store']);

});