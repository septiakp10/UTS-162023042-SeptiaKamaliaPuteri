<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;


Route::get('/', function () {
    return view('login');
});

Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [ProductsController::class, 'index']);

    Route::get('/products/create', [ProductsController::class, 'create']);
    Route::post('/products/store', [ProductsController::class, 'store']);

    Route::get('/products/edit/{id}', [ProductsController::class, 'edit']);
    Route::post('/products/update/{id}', [ProductsController::class, 'update']);

    Route::get('/products/delete/{id}', [ProductsController::class, 'destroy']);
});