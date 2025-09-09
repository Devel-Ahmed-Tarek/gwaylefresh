<?php

use App\Http\Controllers\BoxController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Homepage and main pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/delivery-zones', [HomeController::class, 'deliveryZones'])->name('delivery-zones');

// Products routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories/{category}', [ProductController::class, 'category'])->name('products.category');

// Boxes routes
Route::get('/boxes', [BoxController::class, 'index'])->name('boxes.index');
Route::get('/boxes/{box}', [BoxController::class, 'show'])->name('boxes.show');
Route::get('/boxes/builder', [BoxController::class, 'builder'])->name('boxes.builder');
Route::get('/boxes/family', [BoxController::class, 'familyBoxes'])->name('boxes.family');
Route::get('/boxes/organic', [BoxController::class, 'organicBoxes'])->name('boxes.organic');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// AJAX routes
Route::prefix('api')->group(function () {
    // Home AJAX
    Route::get('/delivery-zones', [HomeController::class, 'getDeliveryZones']);

    // Product AJAX
    Route::get('/products/search', [ProductController::class, 'search']);
    Route::get('/products/{product}/details', [ProductController::class, 'getProductDetails']);

    // Box AJAX
    Route::get('/boxes/{box}/details', [BoxController::class, 'getBoxDetails']);
    Route::post('/boxes/calculate-price', [BoxController::class, 'calculateCustomBoxPrice']);

    // Cart AJAX
    Route::post('/cart/add-product', [CartController::class, 'addProduct']);
    Route::post('/cart/add-box', [CartController::class, 'addBox']);
    Route::put('/cart/update-quantity', [CartController::class, 'updateQuantity']);
    Route::delete('/cart/remove-item', [CartController::class, 'removeItem']);
    Route::delete('/cart/clear', [CartController::class, 'clear']);
    Route::get('/cart/summary', [CartController::class, 'getCartSummary']);
    Route::post('/cart/calculate-delivery', [CartController::class, 'calculateDeliveryFee']);
});

// Include admin routes
require __DIR__ . '/admin.php';
