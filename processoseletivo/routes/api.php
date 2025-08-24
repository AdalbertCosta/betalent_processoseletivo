<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\GatewayController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TransactionController;

// rotas públicas
Route::get('/ping', fn() => ['pong' => true]);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::post('/purchase', [TransactionController::class, 'store']);

// rotas privadas
Route::middleware(['auth:sanctum','role:admin,operator'])
    ->group(function () {
        Route::apiResource('products', ProductController::class);
    });

Route::middleware(['auth:sanctum','role:admin,operator'])->group(function () {
    Route::apiResource('products', ProductController::class);

    Route::get('/gateways', [GatewayController::class, 'index']);
    Route::patch('/gateways/{gateway}/toggle', [GatewayController::class, 'toggle']);
    Route::patch('/gateways/{gateway}/priority', [GatewayController::class, 'updatePriority']);

    Route::get('/clients', [ClientController::class, 'index']);
    Route::get('/clients/{client}', [ClientController::class, 'show']);

    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show']);
    Route::post('/transactions/{transaction}/refund', [TransactionController::class, 'refund']);
});

