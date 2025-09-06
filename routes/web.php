<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

Route::get('/', [MenuController::class, 'index'])->name('home');


// Menu routes
Route::resource('menus', MenuController::class);

// Order routes
Route::resource('orders', OrderController::class)->except(['edit', 'update', 'destroy']);
