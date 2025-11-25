<?php
use App\Http\Controllers\FrontController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;

Route::get('/', [FrontController::class,'home'])->name('products.index');
Route::get('/products/{product}', [FrontController::class,'show'])->name('products.show');

Route::get('/login',[AuthController::class,'showLogin'])->name('login.form');
Route::post('/login',[AuthController::class,'login'])->name('login');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

Route::get('/register',[AuthController::class,'showRegister'])->name('register.form');
Route::post('/register',[AuthController::class,'register'])->name('register.store');

Route::middleware('auth')->group(function(){
    Route::get('/cart',[CartController::class,'index'])->name('cart.index');
    Route::post('/cart/add',[CartController::class,'add'])->name('cart.add');
    Route::post('/cart/remove',[CartController::class,'remove'])->name('cart.remove');
});

Route::middleware(['auth','admin'])->prefix('admin')->group(function(){
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('products', AdminProductController::class);
});
