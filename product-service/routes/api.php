<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Semua route produk wajib melewati JWT validation middleware
Route::middleware('jwt.auth')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
});
