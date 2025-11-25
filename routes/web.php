<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SettingController;

Route::get('/', function () {
    return redirect('/products');
});

Route::resource('products', ProductController::class);
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
