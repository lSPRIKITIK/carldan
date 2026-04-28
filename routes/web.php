<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController; 
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('layouts.app');
});

Route::resource('materials', MaterialController::class);
Route::resource('products', ProductController::class);
Route::resource('productions', ProductionController::class);
Route::resource('orders', OrderController::class);
Route::resource('dashboard', SalesController::class);
Route::resource('payments', PaymentController::class);
Route::resource('payments', PaymentController::class);


