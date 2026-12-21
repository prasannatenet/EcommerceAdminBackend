<?php

use App\Http\Controllers\Admin\AbandonedCartController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\ProductAttributeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));

Route::get('/categories/add.html', fn () => redirect()->route('admin.categories.create'));
Route::get('/categories/attributes/add.html', fn () => redirect()->route('admin.attributes.create'));
Route::get('/categories/tags/add.html', fn () => redirect()->route('admin.tags.create'));
Route::get('/categories/brands/add.html', fn () => redirect()->route('admin.brands.create'));

Route::middleware('guest:admin')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:3,1')->name('password.update');
});

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/products', ProductController::class)->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/drafts', [ProductController::class, 'drafts'])->name('products.drafts');
    Route::get('/products/stocks', [ProductController::class, 'stocks'])->name('products.stocks');
    Route::get('/products/stocks/export', [ProductController::class, 'exportStocks'])->name('products.stocks.export');
    Route::get('/products/stocks/add', [ProductController::class, 'createStock'])->name('products.stocks.create');
    Route::post('/products/stocks', [ProductController::class, 'storeStock'])->name('products.stocks.store');
    Route::post('/inventory/{product}/sales', [ProductController::class, 'storeInventorySale'])->name('inventory.sales.store');
    Route::get('/products/review', [ProductController::class, 'reviews'])->name('products.review');
    Route::patch('/products/{product}/status', [ProductController::class, 'updateStatus'])->name('products.status');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/reviews', [ProductController::class, 'productReviews'])->name('products.reviews');
    Route::get('/inventory/{product}', [ProductController::class, 'inventoryShow'])->name('inventory.show');
    Route::get('/inventory', [ProductController::class, 'inventory'])->name('inventory.index');
    Route::view('/orders', 'admin.orders.index')->name('orders.index');
    Route::view('/sales-reports', 'admin.sales-reports')->name('sales-reports.index');
    Route::view('/orders/return-and-refund', 'admin.orders.return-and-refund')->name('orders.return-and-refund');
    Route::view('/orders/abandoned-cart', 'admin.orders.abandon-cart')->name('orders.abandoned-cart');
    Route::get('/orders/abandoned-cart/{cartId}', [AbandonedCartController::class, 'show'])->whereNumber('cartId')->name('orders.abandoned-cart.show');
    Route::view('/abandoned-cart', 'admin.orders.abandon-cart')->name('abandoned-cart.index');
    Route::view('/orders/transactions', 'admin.orders.transactions')->name('orders.transactions');
    Route::view('/transactions', 'admin.orders.transactions')->name('transactions.index');
    Route::view('/customers', 'admin.customers.index')->name('customers.index');
    Route::get('/customers/{customerId}', [CustomerController::class, 'show'])->whereNumber('customerId')->name('customers.show');
    Route::get('/orders/{orderId}', [OrderController::class, 'show'])->whereNumber('orderId')->name('orders.show');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/catalog/attributes', [ProductAttributeController::class, 'index'])->name('attributes.index');
    Route::get('/catalog/attributes/create', [ProductAttributeController::class, 'create'])->name('attributes.create');
    Route::post('/catalog/attributes', [ProductAttributeController::class, 'store'])->name('attributes.store');
    Route::get('/catalog/attributes/{attribute}/edit', [ProductAttributeController::class, 'edit'])->name('attributes.edit');
    Route::put('/catalog/attributes/{attribute}', [ProductAttributeController::class, 'update'])->name('attributes.update');
    Route::delete('/catalog/attributes/{attribute}', [ProductAttributeController::class, 'destroy'])->name('attributes.destroy');
    Route::get('/catalog/brands', [BrandController::class, 'index'])->name('brands.index');
    Route::get('/catalog/brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::post('/catalog/brands', [BrandController::class, 'store'])->name('brands.store');
    Route::get('/catalog/brands/{brand}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('/catalog/brands/{brand}', [BrandController::class, 'update'])->name('brands.update');
    Route::get('/catalog/tags', [TagController::class, 'index'])->name('tags.index');
    Route::get('/catalog/tags/create', [TagController::class, 'create'])->name('tags.create');
    Route::post('/catalog/tags', [TagController::class, 'store'])->name('tags.store');
    Route::get('/catalog/tags/{tag}/edit', [TagController::class, 'edit'])->name('tags.edit');
    Route::put('/catalog/tags/{tag}', [TagController::class, 'update'])->name('tags.update');
    Route::delete('/catalog/tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
