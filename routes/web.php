<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Productcontroller;


Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// Route untuk daftar produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// Route untuk detail produk
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
// ... routes lainnya (misalnya cart dari sebelumnya)



