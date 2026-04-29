<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController; 
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;


Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

// 2. Load all of your other resource routes
Route::resource('materials', MaterialController::class);
Route::resource('products', ProductController::class);
Route::resource('productions', ProductionController::class);
Route::resource('orders', OrderController::class);
Route::resource('payments', PaymentController::class);

