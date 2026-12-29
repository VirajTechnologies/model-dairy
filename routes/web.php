<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CollectionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\LocationController as AdminLocationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductUnitController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShopController as AdminShopController;
use App\Http\Controllers\Employee\AuthController as EmployeeAuthController;
use App\Http\Controllers\Employee\CollectionController as EmployeeCollectionController;
use App\Http\Controllers\Employee\HomeController;
use App\Http\Controllers\Employee\LocationController as EmployeeLocationController;
use App\Http\Controllers\Employee\OrderController as EmployeeOrderController;
use App\Http\Controllers\Employee\ShopController as EmployeeShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EmployeeAuthController::class, 'showLogin'])->name('employee.login');
Route::post('/login', [EmployeeAuthController::class, 'login'])->name('employee.login.submit');

Route::middleware('employee')->group(function () {
    Route::post('/logout', [EmployeeAuthController::class, 'logout'])->name('employee.logout');
    Route::get('/home', HomeController::class)->name('employee.home');
    Route::get('/shops', [EmployeeShopController::class, 'index'])->name('employee.shops');
    Route::post('/shops', [EmployeeShopController::class, 'store'])->name('employee.shops.store');
    Route::get('/collections', [EmployeeCollectionController::class, 'index'])->name('employee.collections');
    Route::post('/collections/{shop}', [EmployeeCollectionController::class, 'store'])->name('employee.collections.store');
    Route::get('/orders/create', [EmployeeOrderController::class, 'create'])->name('employee.orders.create');
    Route::post('/orders/cart', [EmployeeOrderController::class, 'saveCart'])->name('employee.orders.cart');
    Route::get('/orders/review', [EmployeeOrderController::class, 'review'])->name('employee.orders.review');
    Route::post('/orders/cancel', [EmployeeOrderController::class, 'cancel'])->name('employee.orders.cancel');
    Route::post('/orders', [EmployeeOrderController::class, 'store'])->name('employee.orders.store');
    Route::get('/history', [EmployeeOrderController::class, 'history'])->name('employee.history');
    Route::get('/receipts/{order}', [EmployeeOrderController::class, 'receipt'])->name('employee.receipts.show');
    Route::get('/printer', [EmployeeOrderController::class, 'printer'])->name('employee.printer');
    Route::post('/location', [EmployeeLocationController::class, 'store'])->name('employee.location.store');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::get('/forgot-password', [AdminAuthController::class, 'showForgot'])->name('password.forgot');
    Route::post('/forgot-password', [AdminAuthController::class, 'sendOtp'])->name('password.email');
    Route::post('/reset-password', [AdminAuthController::class, 'resetPassword'])->name('password.update');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/categories/data', [ProductCategoryController::class, 'data'])->name('categories.data');
        Route::get('/categories', [ProductCategoryController::class, 'index'])->name('categories');
        Route::post('/categories', [ProductCategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{productCategory}', [ProductCategoryController::class, 'update'])->name('categories.update');
        Route::post('/categories/{productCategory}/toggle', [ProductCategoryController::class, 'toggle'])->name('categories.toggle');
        Route::get('/units/data', [ProductUnitController::class, 'data'])->name('units.data');
        Route::get('/units', [ProductUnitController::class, 'index'])->name('units');
        Route::post('/units', [ProductUnitController::class, 'store'])->name('units.store');
        Route::put('/units/{productUnit}', [ProductUnitController::class, 'update'])->name('units.update');
        Route::post('/units/{productUnit}/toggle', [ProductUnitController::class, 'toggle'])->name('units.toggle');
        Route::get('/employees/data', [EmployeeController::class, 'data'])->name('employees.data');
        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::post('/employees/{employee}/toggle', [EmployeeController::class, 'toggle'])->name('employees.toggle');
        Route::post('/employees/{employee}/reset-pin', [EmployeeController::class, 'resetPin'])->name('employees.reset-pin');
        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
        Route::get('/locations/data', [AdminLocationController::class, 'data'])->name('locations.data');
        Route::get('/locations', [AdminLocationController::class, 'index'])->name('locations');
        Route::get('/products/data', [ProductController::class, 'data'])->name('products.data');
        Route::get('/products', [ProductController::class, 'index'])->name('products');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::post('/products/{product}/toggle', [ProductController::class, 'toggle'])->name('products.toggle');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::get('/shops/data', [AdminShopController::class, 'data'])->name('shops.data');
        Route::get('/shops', [AdminShopController::class, 'index'])->name('shops');
        Route::post('/shops', [AdminShopController::class, 'store'])->name('shops.store');
        Route::put('/shops/{shop}', [AdminShopController::class, 'update'])->name('shops.update');
        Route::delete('/shops/{shop}', [AdminShopController::class, 'destroy'])->name('shops.destroy');
        Route::get('/orders/data', [AdminOrderController::class, 'data'])->name('orders.data');
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');
        Route::post('/orders/{order}/void', [AdminOrderController::class, 'void'])->name('orders.void');
        Route::get('/orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
        Route::get('/collections/data', [CollectionController::class, 'data'])->name('collections.data');
        Route::get('/collections/log-data', [CollectionController::class, 'logData'])->name('collections.log-data');
        Route::get('/collections', [CollectionController::class, 'index'])->name('collections');
        Route::get('/collections/export', [CollectionController::class, 'export'])->name('collections.export');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
