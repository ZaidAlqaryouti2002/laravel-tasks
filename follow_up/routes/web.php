<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/users', [UserController::class, 'index']);
Route::get('/userCreate', [UserController::class, 'create'])->name('createUser');
Route::post('/userCreate', [UserController::class, 'store'])->name('storeUser');
Route::get('/userEdit/{id}', [UserController::class, 'edit'])->name('editUser');
Route::patch('userEdit/{id}', [UserController::class, 'update'])->name('updateUser');
Route::delete('userDelete/{id}', [UserController::class, 'destroy'])->name('deleteUser');
