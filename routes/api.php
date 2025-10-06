<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    ProductController,
    TagController,
    UserController,
    CartController,
    OrderController,
    PaymentController,
    WishlistItemController,
    AddressController
};
// ✅ Import the Mongo Reviews controller (note the namespace)
use App\Http\Controllers\Api\Mongo\ReviewController as MongoReviewController;

/*
|--------------------------------------------------------------------------
| Public Endpoints (No Auth)
|--------------------------------------------------------------------------
*/
Route::apiResource('products', ProductController::class)->only(['index', 'show']);
Route::apiResource('tags', TagController::class)->only(['index', 'show']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Public Reviews (read-only)
|--------------------------------------------------------------------------
*/
Route::get('reviews',        [MongoReviewController::class, 'index']);
Route::get('reviews/{id}',   [MongoReviewController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Protected Endpoints (Authenticated via Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Session-like auth
    Route::get('/me',          [AuthController::class, 'me']);
    Route::post('/logout',     [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);

    // Customer features
    Route::get('users/{user}/cart', [CartController::class, 'userCart']);
    Route::get('carts/{cart}',      [CartController::class, 'show']);
    Route::post('carts/add-item',   [CartController::class, 'addItem']);
    Route::patch('carts/update-item',[CartController::class, 'updateItem']);
    Route::delete('carts/remove-item/{cartItem}', [CartController::class, 'removeItem']);
    Route::delete('carts/{cart}/clear',           [CartController::class, 'clear']);

    Route::apiResource('orders', OrderController::class)->only(['index','show','store','update','destroy']);
    Route::post('payments', [PaymentController::class, 'store']);

    // ✅ Reviews (write ops require login; user_id taken from token)
    Route::post('reviews',              [MongoReviewController::class, 'store']);
    Route::put('reviews/{id}',          [MongoReviewController::class, 'update']);
    Route::patch('reviews/{id}',        [MongoReviewController::class, 'update']);
    Route::delete('reviews/{id}',       [MongoReviewController::class, 'destroy']);

    // Wishlist
    Route::get('wishlist',  [WishlistItemController::class, 'index']);
    Route::post('wishlist', [WishlistItemController::class, 'store']);
    Route::delete('wishlist/{wishlistItem}', [WishlistItemController::class, 'destroy']);

    // Addresses
    Route::get('addresses',  [AddressController::class, 'index']);
    Route::post('addresses', [AddressController::class, 'store']);
    Route::put('addresses/{address}',    [AddressController::class, 'update']);
    Route::delete('addresses/{address}', [AddressController::class, 'destroy']);

    // ✅ Admin-only CRUD for products (permission check inside controller/policy)
    Route::post('/products',              [ProductController::class, 'store']);
    Route::put('/products/{product}',     [ProductController::class, 'update']);
    Route::delete('/products/{product}',  [ProductController::class, 'destroy']);
});


use App\Http\Controllers\AuthOtpController;

Route::post('/auth/request-otp', [AuthOtpController::class, 'requestOtp']);
Route::post('/auth/verify-otp',  [AuthOtpController::class, 'verifyOtp']);



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me',          [AuthController::class, 'me']);
    Route::post('/logout',     [AuthController::class, 'logout']);      // <-- POST
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);   // <-- POST
});

use App\Http\Controllers\BranchController;

Route::get('/branches', [BranchController::class, 'index']);
Route::get('/branches/{branch}', [BranchController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/branches', [BranchController::class, 'store']);
    Route::put('/branches/{branch}', [BranchController::class, 'update']);
    Route::delete('/branches/{branch}', [BranchController::class, 'destroy']);
});
