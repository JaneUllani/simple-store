<?php

use App\Http\Controllers\Admin\CategoryContoller;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductContoller;
use App\Http\Controllers\Admin\OrderController as AdminOrderContoller;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
});
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });
//Categories - full resource CRUD
Route::get('/categories', [CategoryController::class, 'index']);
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
    //all logged-in users
});
Route::get('/payment/{order}', [PaymentController::class, 'pay'])
->name('payment.pay');

Route::get('/payment/{order}/success', [PaymentController::class, 'success'])
->name('payment.success');

Route::get('/payment/{order}/failure', [PaymentController::class, 'failure'])
->name('payment.failure');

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

// Temporary email preview - remove before deploying
Route::get('/email-preview', function () {
$order = \App\Models\Order::with('orderItems.product')->latest()->first();
return new \App\Mail\OrderPlaced($order);
});

Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->name('admin')
    ->group(function(){
});
require __DIR__.'/auth.php';