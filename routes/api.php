<?php

use App\Http\Controllers\Api\BoxController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DeliveryZoneController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API Routes
Route::prefix('v1')->group(function () {

    // Categories API
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::get('/categories/{category}/products', [CategoryController::class, 'products']);

    // Products API
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::get('/products/search/{query}', [ProductController::class, 'search']);
    Route::get('/products/featured', [ProductController::class, 'featured']);
    Route::get('/products/on-sale', [ProductController::class, 'onSale']);

    // Boxes API
    Route::get('/boxes', [BoxController::class, 'index']);
    Route::get('/boxes/{box}', [BoxController::class, 'show']);
    Route::get('/boxes/family', [BoxController::class, 'familyBoxes']);
    Route::get('/boxes/organic', [BoxController::class, 'organicBoxes']);
    Route::post('/boxes/calculate-price', [BoxController::class, 'calculateCustomBoxPrice']);

    // Delivery Zones API
    Route::get('/delivery-zones', [DeliveryZoneController::class, 'index']);
    Route::get('/delivery-zones/{zone}', [DeliveryZoneController::class, 'show']);
    Route::post('/delivery-zones/calculate-fee', [DeliveryZoneController::class, 'calculateDeliveryFee']);

    // Cart API (Session-based for guests)
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/add-product', [CartController::class, 'addProduct']);
        Route::post('/add-box', [CartController::class, 'addBox']);
        Route::put('/update-quantity', [CartController::class, 'updateQuantity']);
        Route::delete('/remove-item', [CartController::class, 'removeItem']);
        Route::delete('/clear', [CartController::class, 'clear']);
        Route::get('/summary', [CartController::class, 'getCartSummary']);
        Route::post('/calculate-delivery', [CartController::class, 'calculateDeliveryFee']);
    });

    // Orders API (Requires authentication)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::put('/orders/{order}', [OrderController::class, 'update']);
        Route::delete('/orders/{order}', [OrderController::class, 'cancel']);
    });

    // Guest Orders (without authentication)
    Route::post('/guest-orders', [OrderController::class, 'storeGuestOrder']);
    Route::get('/guest-orders/{orderNumber}', [OrderController::class, 'showGuestOrder']);
});