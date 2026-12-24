<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/',[ProductController::class,"index"]);
Route::get('/products',[ProductController::class,"getItems"]);
Route::post('/products',[ProductController::class,"addItem"]);

