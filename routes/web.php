<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AccountsManagementController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdsManagementController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\ProductManagementController;
use App\Http\Controllers\Admin\ShopSaleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cache-clear helper (dev use)
Route::get('/fix-cache', function () {
    \Illuminate\Support\Facades\Artisan::call('route:clear');
    \Illuminate\Support\Facades\Artisan::call('config:clear');
    \Illuminate\Support\Facades\Artisan::call('cache:clear');
    \Illuminate\Support\Facades\Artisan::call('clear-compiled');
    return 'Optimization caches completely cleared!';
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES — session-based, role: admin | manager | cashier
|--------------------------------------------------------------------------
*/

Route::middleware(['role:admin|manager|cashier'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*--- Dashboard ---*/
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

        /*--- Profile ---*/
        Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
        Route::post('/profile/update', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/change-password', [AdminProfileController::class, 'changePassword'])->name('profile.change-password');

        /*--- User Management (admin only — gate enforced inside controller) ---*/
        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
        Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
        Route::post('/users/{id}/update', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.delete');
        Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        /*--- Inventory Management ---*/
        Route::get('/inventory', [InventoryController::class, 'inventoryList'])->name('inventory.index');
        Route::get('/inventory/list', [InventoryController::class, 'inventoryList'])->name('inventory.list');
        Route::post('/inventory/update', [InventoryController::class, 'inventoryUpdate'])->name('inventory.update');
        Route::get('/inventory/accounts', [InventoryController::class, 'inventoryAccounts'])->name('inventory.accounts');

        /*--- Category quick-add (AJAX from Add Medicine form) ---*/
        Route::post('/categories/quick-add', [ProductManagementController::class, 'quickAddCategory'])->name('categories.quick-add');

        /*--- Product Management (under inventory) ---*/
        Route::get('/products', [ProductManagementController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductManagementController::class, 'create'])->name('products.create');
        Route::get('/products/{id}/edit', [ProductManagementController::class, 'edit'])->name('products.edit');
        Route::get('/products/{id}', [ProductManagementController::class, 'show'])->name('products.show');
        Route::post('/products/store', [ProductManagementController::class, 'store'])->name('products.store');
        Route::put('/products/{id}/update', [ProductManagementController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [ProductManagementController::class, 'destroy'])->name('products.delete');
        Route::patch('/products/{id}/toggle-status', [ProductManagementController::class, 'toggleStatus'])->name('products.toggle-status');

        /*--- Customer Management ---*/
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/order-history/{id}', [CustomerController::class, 'orderHistory'])->name('customers.order.history');

        /*--- Order Management ---*/
        Route::get('/orders', [AdminOrderController::class, 'order_index'])->name('orders.index');
        Route::get('/orders/new', [AdminOrderController::class, 'newOrdersPage'])->name('orders.new.page');
        Route::get('/orders/new-orders', [AdminOrderController::class, 'newOrders'])->name('orders.new');
        Route::post('/orders/{id}/accept', [AdminOrderController::class, 'acceptOrder'])->name('orders.accept');
        Route::post('/orders/{id}/reject', [AdminOrderController::class, 'rejectOrder'])->name('orders.reject');
        Route::post('/orders/{id}/payment-callback', [AdminOrderController::class, 'paymentCallback'])->name('orders.payment.callback');
        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{id}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.update.status');

        /*--- Sales Management (POS checkout) ---*/
        Route::get('/sales', [ShopSaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/create', [ShopSaleController::class, 'create'])->name('sales.create');
        Route::get('/sales/search-products', [ShopSaleController::class, 'searchProducts'])->name('sales.search');
        Route::get('/sales/products-by-category', [ShopSaleController::class, 'productsByCategory'])->name('sales.products-by-category');
        Route::post('/sales', [ShopSaleController::class, 'store'])->name('sales.store');
        Route::get('/sales/{id}', [ShopSaleController::class, 'show'])->name('sales.show');
        Route::get('/sales/{id}/invoice', [ShopSaleController::class, 'invoice'])->name('sales.invoice');
        Route::get('/sales/{id}/pos-invoice', [ShopSaleController::class, 'posInvoice'])->name('sales.pos-invoice');

        /*--- Accounts Management ---*/
        Route::get('/accounts/order-history', [AccountsManagementController::class, 'orderHistory'])->name('accounts.order.history');
        Route::get('/salary', [AccountController::class, 'salary'])->name('salary.index');
        Route::post('/salary/store', [AccountController::class, 'salaryStore'])->name('salary.store');
        Route::post('/salary/{id}/update', [AccountController::class, 'salaryUpdate'])->name('salary.update');
        Route::delete('/salary/{id}/delete', [AccountController::class, 'salaryDelete'])->name('salary.delete');

        /*--- Expenses ---*/
        Route::post('/expenses/store', [AccountController::class, 'storeExpense'])->name('expenses.store');
        Route::delete('/expenses/{id}/delete', [AccountController::class, 'destroyExpense'])->name('expenses.destroy');

        /*--- Ads Management ---*/
        Route::get('/ads', [AdsManagementController::class, 'index'])->name('ads.index');
        Route::post('/ads', [AdsManagementController::class, 'store'])->name('ads.store');
        Route::post('/ads/{id}/update', [AdsManagementController::class, 'update'])->name('ads.update');
        Route::post('/ads/{id}/toggle', [AdsManagementController::class, 'toggle'])->name('ads.toggle');
        Route::delete('/ads/{id}', [AdsManagementController::class, 'destroy'])->name('ads.destroy');
        Route::post('/ads/{id}/remove-text', [AdsManagementController::class, 'removeText'])->name('ads.remove-text');

        /*--- History Log ---*/
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity.logs');
    });
