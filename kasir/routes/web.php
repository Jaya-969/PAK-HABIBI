<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;

Route::get('/', function () {
    return view('welcome');
});

Route ::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/create', [ProductController::class, 'edit'])
    ->name('products.edit');

Route::post('/products', [ProductController::class, 'update'])
    ->name('products.update');

Route::get('/majors', function () {
    return view('majors.index');
});

Route::get('/majors/create', function () {
    return view('majors.create');
});

Route ::get('/sales', [App\Http\Controllers\SaleController::class, 'index'])
    ->name('sales.index');

Route::get('/sales/create', [App\Http\Controllers\SaleController::class, 'create'])
    ->name('sales.create');
Route::post('/sales/cart', [App\Http\Controllers\SaleController::class, 'addToCart'])
    ->name('cart.add');

Route::post('/sales/cart/update', [App\Http\Controllers\SaleController::class, 'updateCart'])
    ->name('cart.update');

Route::delete('/sales/cart/{id}', [App\Http\Controllers\SaleController::class, 'removeCart'])
    ->name('cart.remove');

Route::post('/sales/checkout', [App\Http\Controllers\SaleController::class, 'checkout'])
    ->name('sale.checkout');

Route::get('/sales/receipt/{transaction}', [App\Http\Controllers\SaleController::class, 'receipt'])
    ->name('receipt');
