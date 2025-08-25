<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('profile', [AuthController::class, 'profile']);

    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    Route::get('/orders', [OrderController::class, 'index']);   // Buyurtmalar ro‘yxati
    Route::post('/orders', [OrderController::class, 'store']);  // Yangi buyurtma

    //Route::post('/products', [ProductController::class, 'store']);
   // Route::apiResource('products', ProductController::class);
});

Route::middleware(['auth:api', 'is_admin'])->prefix('admin')->group(function () {
    Route::apiResource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::get('orders', [App\Http\Controllers\Admin\OrderController::class, 'index']);
    Route::put('orders/{order}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus']);
});



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
