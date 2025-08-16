<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\ProductionController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\DashboardController;

Route::middleware(['throttle:api'])->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/dashboard', [DashboardController::class, 'stats']);

        Route::apiResource('inventory', InventoryController::class);
        Route::apiResource('production', ProductionController::class);
        Route::apiResource('orders', OrderController::class);
        Route::apiResource('customers', CustomerController::class);

        Route::post('/orders/{order}/export/pdf', [OrderController::class, 'exportPdf']);
        Route::post('/orders/{order}/export/excel', [OrderController::class, 'exportExcel']);

        Route::get('/reports/inventory', [DashboardController::class, 'inventoryReport']);
        Route::get('/reports/production', [DashboardController::class, 'productionReport']);
        Route::get('/reports/orders', [DashboardController::class, 'ordersReport']);
    });
});
