<?php

use App\Http\Controllers\Admin\BoxController;
use App\Http\Controllers\Admin\BoxItemController;
use App\Http\Controllers\Admin\BoxSizeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryZoneController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "admin" middleware group. Make something great!
|
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // Login (without middleware)
    Route::get('/login', [DashboardController::class, 'showLogin'])->name('login');
    Route::post('/login', [DashboardController::class, 'login'])->name('login.post');

    // Protected routes (require admin authentication)
    Route::middleware(['admin'])->group(function () {
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');

        // Test Permissions
        Route::get('/test-permissions', function () {
            return view('admin.test-permissions');
        })->name('test-permissions');

        // Profile
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

        // Logout
        Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');

        // Products
        Route::resource('products', ProductController::class);

        // Categories
        Route::resource('categories', CategoryController::class);

        // Orders
        Route::resource('orders', OrderController::class);
        Route::get('orders-quick-create', [OrderController::class, 'quickCreate'])->name('orders.quick-create');
        Route::post('orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::post('orders/{order}/update-type', [OrderController::class, 'updateType'])->name('orders.update-type');
        Route::get('orders-statistics', [OrderController::class, 'statistics'])->name('orders.statistics');
        Route::get('orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');

        // AJAX routes for orders
        Route::get('api/products/{product}', [OrderController::class, 'getProductDetails'])->name('api.products.details');
        Route::get('api/boxes/{box}', [OrderController::class, 'getBoxDetails'])->name('api.boxes.details');
        Route::get('api/boxes-sizes', [OrderController::class, 'getBoxSizes'])->name('api.boxes.sizes');
        Route::post('api/calculate-totals', [OrderController::class, 'calculateTotals'])->name('api.calculate-totals');

        // AJAX routes for customers
        Route::get('api/customers/search', [OrderController::class, 'searchCustomers'])->name('api.customers.search');

        // Boxes
        Route::resource('boxes', BoxController::class);
        Route::get('boxes/{box}/sizes', [BoxSizeController::class, 'showBoxSizes'])->name('boxes.sizes');

        // Box Items
        Route::resource('box-items', BoxItemController::class);
        Route::get('boxes/{box}/items', [BoxItemController::class, 'showBoxItems'])->name('boxes.items');
        Route::post('box-items/add-product', [BoxItemController::class, 'addProduct'])->name('box-items.add-product');
        Route::post('box-items/remove-product', [BoxItemController::class, 'removeProduct'])->name('box-items.remove-product');
        Route::post('box-items/update-sort-order', [BoxItemController::class, 'updateSortOrder'])->name('box-items.update-sort-order');
        Route::get('box-items/available-products', [BoxItemController::class, 'getAvailableProducts'])->name('box-items.available-products');

        // Box Sizes
        Route::resource('box-sizes', BoxSizeController::class);
        Route::post('box-sizes/{boxSize}/toggle-status', [BoxSizeController::class, 'toggleStatus'])->name('box-sizes.toggle-status');

        // Customers
        Route::resource('customers', CustomerController::class);

        // Delivery Zones
        Route::resource('delivery-zones', DeliveryZoneController::class);

        // Roles & Permissions Management
        Route::prefix('roles-permissions')->name('roles-permissions.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\RolePermissionController::class, 'index'])->name('index');
            Route::get('/roles/{role}/edit', [\App\Http\Controllers\Admin\RolePermissionController::class, 'editRole'])->name('edit-role');
            Route::put('/roles/{role}', [\App\Http\Controllers\Admin\RolePermissionController::class, 'updateRole'])->name('update-role');
            Route::get('/roles/create', [\App\Http\Controllers\Admin\RolePermissionController::class, 'createRole'])->name('create-role');
            Route::post('/roles', [\App\Http\Controllers\Admin\RolePermissionController::class, 'storeRole'])->name('store-role');
            Route::delete('/roles/{role}', [\App\Http\Controllers\Admin\RolePermissionController::class, 'destroyRole'])->name('destroy-role');

            Route::get('/admins/{admin}/edit', [\App\Http\Controllers\Admin\RolePermissionController::class, 'editAdmin'])->name('edit-admin');
            Route::put('/admins/{admin}', [\App\Http\Controllers\Admin\RolePermissionController::class, 'updateAdmin'])->name('update-admin');

            Route::get('/permissions/create', [\App\Http\Controllers\Admin\RolePermissionController::class, 'createPermission'])->name('create-permission');
            Route::post('/permissions', [\App\Http\Controllers\Admin\RolePermissionController::class, 'storePermission'])->name('store-permission');
            Route::delete('/permissions/{permission}', [\App\Http\Controllers\Admin\RolePermissionController::class, 'destroyPermission'])->name('destroy-permission');
        });
    });
});
