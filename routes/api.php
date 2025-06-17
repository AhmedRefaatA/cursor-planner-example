<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Version 1 API Routes
Route::prefix('v1')->group(function () {
    
    // Authentication routes
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    
    // Public routes (no authentication required)
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{category}', [CategoryController::class, 'show']);
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{product}', [ProductController::class, 'show']);
    Route::get('categories/{category}/products', [ProductController::class, 'byCategory']);
    
    // Protected routes (authentication required)
    Route::middleware('auth:sanctum')->group(function () {
        // User info
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        
        // Cart management
        Route::prefix('cart')->group(function () {
            Route::get('/', [CartController::class, 'index']);
            Route::post('add', [CartController::class, 'add']);
            Route::put('update/{productId}', [CartController::class, 'update']);
            Route::delete('remove/{productId}', [CartController::class, 'remove']);
            Route::delete('clear', [CartController::class, 'clear']);
        });
        
        // Order management
        Route::prefix('orders')->group(function () {
            Route::get('/', [OrderController::class, 'index']);
            Route::post('/', [OrderController::class, 'store']);
            Route::get('{order}', [OrderController::class, 'show']);
            Route::put('{order}/cancel', [OrderController::class, 'cancel']);
        });
    });
});

// Fallback route for unmatched API requests
Route::fallback(function () {
    return response()->json([
        'message' => 'API endpoint not found'
    ], 404);
}); 