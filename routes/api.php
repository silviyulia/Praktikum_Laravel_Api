<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

//Route::get('/products', [ProductsController::class, 'index']);

Route::apiResource('/products', ProductController::class); 