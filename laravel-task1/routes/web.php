<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Task1;

Route::get('/', [Task1::class, 'index'])->name('home');
