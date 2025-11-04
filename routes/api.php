<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\Auth\BranchAuthController;

Route::prefix('v1/auth')->group(function () {
    Route::post('/login', [BranchAuthController::class, 'login']);
    Route::middleware('jwt.auth')->group(function () {
        Route::get('/me', [BranchAuthController::class, 'me']);
        Route::post('/logout', [BranchAuthController::class, 'logout']);
    });
});

Route::middleware(['jwt.auth'])->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);

    Route::middleware(['central.only'])->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    });
});

Route::middleware(['jwt.auth'])->group(function () {
    Route::get('/stocks', [StockController::class, 'index']);
    
    // İlçe ürün talep eder
    Route::post('/stocks/attempt-purchase', [StockController::class, 'attemptPurchase']);

    // 🔄 Transfer işlemleri
    Route::get('/transfers', [StockTransferController::class, 'index']);
    Route::post('/transfers', [StockTransferController::class, 'store']);
    Route::get('/transfers/pending/{branchId}', [StockTransferController::class, 'pendingTransfers']);

    // ✅ Merkez onay işlemleri
    Route::middleware(['central.only'])->group(function () {
        Route::put('/transfers/{id}/approve', [StockTransferController::class, 'approve']);
        Route::put('/transfers/{id}/reject', [StockTransferController::class, 'reject']);
    });
});