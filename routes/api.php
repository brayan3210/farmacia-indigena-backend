<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

// ----- Auth (public) -----
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me',     [AuthController::class, 'me']);
        Route::post('/logout',[AuthController::class, 'logout']);
    });
});

// ----- Public catalog -----
Route::prefix('products')->group(function () {
    Route::get('/',               [ProductController::class, 'index']);
    Route::get('/categories',     [ProductController::class, 'categories']);
    Route::get('/{product}',      [ProductController::class, 'show']);
});

// ----- Authenticated client routes -----
Route::middleware('auth:sanctum')->group(function () {
    // Profile
    Route::get('/profile',  [ProfileController::class, 'show']);
    Route::put('/profile',  [ProfileController::class, 'update']);

    // Cart
    Route::prefix('cart')->group(function () {
        Route::get('/',                      [CartController::class, 'index']);
        Route::post('/items',                [CartController::class, 'add']);
        Route::put('/items/{cartItem}',      [CartController::class, 'update']);
        Route::delete('/items/{cartItem}',   [CartController::class, 'remove']);
        Route::delete('/',                   [CartController::class, 'clear']);
    });

    // Orders
    Route::prefix('orders')->group(function () {
        Route::get('/',                      [OrderController::class, 'index']);
        Route::post('/',                     [OrderController::class, 'store']);
        Route::get('/{order}',               [OrderController::class, 'show']);
        Route::post('/{order}/pay',          [OrderController::class, 'pay']);
    });
});

// ----- Admin routes -----
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ReportController::class, 'dashboard']);

    // Products CRUD
    Route::prefix('products')->group(function () {
        Route::get('/',                      [AdminProductController::class, 'index']);
        Route::post('/',                     [AdminProductController::class, 'store']);
        Route::get('/categories',            [AdminProductController::class, 'categories']);
        Route::get('/{product}',             [AdminProductController::class, 'show']);
        Route::put('/{product}',             [AdminProductController::class, 'update']);
        Route::delete('/{product}',          [AdminProductController::class, 'destroy']);
        Route::post('/{product}/image',      [AdminProductController::class, 'uploadImage']);
    });

    // Orders management
    Route::prefix('orders')->group(function () {
        Route::get('/',              [AdminOrderController::class, 'index']);
        Route::get('/{order}',       [AdminOrderController::class, 'show']);
        Route::put('/{order}',       [AdminOrderController::class, 'update']);
    });

    // Inventory
    Route::prefix('inventory')->group(function () {
        Route::get('/',              [InventoryController::class, 'index']);
        Route::post('/adjust',       [InventoryController::class, 'adjust']);
        Route::get('/low-stock',     [InventoryController::class, 'lowStock']);
    });
});
