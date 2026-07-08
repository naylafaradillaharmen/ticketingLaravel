<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\LikeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/update-profile-image', [AuthController::class, 'updateProfileImage'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/api-like', [LikeController::class, 'toggleLike']);
    Route::get('/api-liked-products', [LikeController::class, 'getLikedProducts']);
});

// Route::post('/products', [ProductController::class, 'index'])->middleware('auth:sanctum');

// // ini kalau misalnya controllernya dipisah sama api
// // route untuk produk
// Route::middleware('auth:sanctum')->group(function (){
//     Route::get('/api-get-products', [ProductController::class, 'getProduk']);
//     Route::get('/api-create-products', [ProductController::class, 'createProduk']);
// });

// // route untuk kategori
// Route::middleware('auth:sanctum')->group(function (){
//     Route::get('/api-get-products', [CategoryController::class, 'getCategories']);
//     Route::get('/api-create-products', [CategoryController::class, 'createCategories']);
// });

// ini kalau dia dah digabung sama api controllernya
Route::apiResource('api-categories', CategoryController::class)->middleware('auth:sanctum');
Route::apiResource('api-product', ProductController::class)->middleware('auth:sanctum');
Route::apiResource('api-order', OrderController::class)->middleware('auth:sanctum');
Route::apiResource('api-order-item', OrderItemController::class)->middleware('auth:sanctum');