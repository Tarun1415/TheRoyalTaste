<?php

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\MenuItemController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\ReportController;
use App\Http\Controllers\Api\Admin\TableController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

// Sanctum-authenticated broadcasting auth endpoint (/api/broadcasting/auth)
Broadcast::routes(['middleware' => ['auth:sanctum']]);

// Public Customer API Routes (rate-limited)
Route::middleware('throttle:120,1')->group(function () {
    Route::get('/menu', [MenuController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show'])->whereNumber('id');
});

Route::middleware('throttle:20,1')->group(function () {
    Route::post('/payment/create', [PaymentController::class, 'create']);
    Route::post('/payment/verify', [PaymentController::class, 'verify']);
    Route::post('/orders', [OrderController::class, 'store']);
});

// Admin Auth & Protected Routes
Route::prefix('admin')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/payments', [ReportController::class, 'payments']);

        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::patch('/orders/{order}/accept', [AdminOrderController::class, 'accept']);
        Route::patch('/orders/{order}/reject', [AdminOrderController::class, 'reject']);
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus']);
        Route::patch('/orders/{order}/mark-paid', [AdminOrderController::class, 'markPaid']);

        Route::apiResource('/menu-items', MenuItemController::class);

        Route::get('/tables', [TableController::class, 'index']);
        Route::post('/tables', [TableController::class, 'store']);
        Route::patch('/tables/{table}', [TableController::class, 'update']);
        Route::delete('/tables/{table}', [TableController::class, 'destroy']);
    });
});
