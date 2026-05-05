<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryContoller;
use App\Http\Controllers\Admin\ProductController as AdminProductContoller;
use App\Http\Controllers\Admin\OrderController as AdminOrderContoller;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
    //more admin routes will be added in future modules

//Categories - full resource CRUD
Route::resource('categories', CategoryController::class);

//Products - full resource CRUD
Route::resource('products', AdminProductContoller::class);

//Orders -view and updates status only
Route::get('/orders',[AdminOrderController::class, 'index'])
->name('orders.index');
Route::get('/orders/{order}', [AdminOrderContoller::class,'show'])
->name('orders.show');
Route::patch('/orders/{order}', [AdminOrderContoller::class, 'update'])
->name('orders.update');

// Public product routes - no login needed
Route::get('/products', [ProductController::class, 'index'])
->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])
->name('products.show');
// Authenticated customer routes
Route::middleware('auth')->group(function () {
// Cart routes
Route::get('/cart', [CartController::class, 'index'])
->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])
->name('cart.add');
Route::patch('/cart/update/{productId}', [CartController::class, 'update'])
->name('cart.update');
Route::delete('/cart/remove/{productId}', [CartController::class, 'remove'])
->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])
->name('cart.clear');
// Order history routes
Route::get('/orders', [OrderController::class, 'index'])
->name('orders.index');
Route::get('/orders/{order}', [OrderController::class, 'show'])
->name('orders.show');
});

Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->name('admin')
    ->group(function(){
});

require __DIR__.'/auth.php';
