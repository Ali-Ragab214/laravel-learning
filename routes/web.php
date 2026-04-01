<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\day1Controller;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::resource('/products',day1Controller::class);
Route::resource('/persons',PersonController::class);
Route::resource('/orders',OrderController::class);

