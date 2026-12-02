<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderitemController;
use App\Http\Controllers\ProductController;

// Dashboard
Route::view('/', 'dashboard')->name('home');


// User Routing
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
Route::get('/addUser', [UserController::class, 'create'])->name('addUser');
Route::post('/storeUser', [UserController::class, 'store'])->name('storeUser');
Route::get('/editUser/{id}', [UserController::class, 'edit'])->name('editUser');
Route::patch('/editUserstore/{id}', [UserController::class, 'update'])->name('updateUser');
Route::delete('/deleteUser/{id}', [UserController::class, 'destroy'])->name('deleteUser');

// Seller Routing
Route::resource('sellers', SellerController::class);

// Order Routing
Route::resource('orders', OrderController::class);

// Order Item Routing
Route::resource('ordersitem', OrderitemController::class);

// Products Routing
Route::resource('products', ProductController::class);

// Categories Routing
Route::resource('categories', CategoryController::class);






