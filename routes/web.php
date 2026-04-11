<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\AssetMaintenanceController;
use App\Http\Controllers\MaintenanceReportController;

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

    Route::get('/reports/maintenance', [MaintenanceReportController::class, 'index']);
    Route::get('/reports/maintenance/export', [MaintenanceReportController::class, 'export']);
    Route::post('/maintenance/{id}/submit', [MaintenanceReportController::class, 'submit']);
    Route::post('/maintenance/{id}/approve-supervisor', [MaintenanceReportController::class, 'approveSupervisor']);
    Route::post('/maintenance/{id}/approve-director', [MaintenanceReportController::class, 'approveDirector']);

    Route::get('/reports/submit', [MaintenanceReportController::class, 'create']);
    Route::post('/reports/submit', [MaintenanceReportController::class, 'store']);
    Route::get('/reports/approve', [MaintenanceReportController::class, 'approveList']);
    Route::get('/reports/get-maintenance', [MaintenanceReportController::class, 'getMaintenance']);
});