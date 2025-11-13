<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientApiController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\ImportExportApiController;
use App\Http\Controllers\Api\LeadApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function() {
    Route::apiResource('clients', ClientApiController::class);
    Route::apiResource('leads', LeadApiController::class)->except(['show']);
    Route::get('dashboard', [DashboardApiController::class, 'metrics']);
    Route::post('import', [ImportExportApiController::class, 'import']);
    Route::get('export', [ImportExportApiController::class, 'export']);
});
