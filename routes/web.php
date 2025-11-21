<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuth;
use App\Http\Controllers\Seller\AuthController as SellerAuth;
use App\Http\Controllers\Customer\AuthController as CustomerAuth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

/*
|-------------------------------------------------------------------------- 
| Admin Routes
|-------------------------------------------------------------------------- 
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuth::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuth::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuth::class, 'logout'])->name('admin.logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // Produk Admin: hapus & edit
        Route::put('/products/{id}', [ProductController::class,'update']);
        Route::delete('/products/{id}', [ProductController::class,'destroy']);
    });
});

/*
|-------------------------------------------------------------------------- 
| Seller Routes
|-------------------------------------------------------------------------- 
*/
Route::prefix('seller')->group(function() {
    Route::get('/login', [SellerAuth::class,'showLoginForm'])->name('seller.login');
    Route::post('/login', [SellerAuth::class,'login'])->name('seller.login.submit');
    Route::post('/logout', [SellerAuth::class,'logout'])->name('seller.logout');

    Route::middleware('auth:seller')->group(function() {
        Route::get('/dashboard', function(){
            return view('seller.dashboard');
        })->name('seller.dashboard');

        // Produk Seller: tambah & edit
        Route::get('/products', [ProductController::class,'index']);
        Route::post('/products', [ProductController::class,'store']);
        Route::put('/products/{id}', [ProductController::class,'update']);
    });
});

/*
|-------------------------------------------------------------------------- 
| Customer Routes
|-------------------------------------------------------------------------- 
*/
Route::get('/login', [CustomerAuth::class,'showLoginForm'])->name('login');
Route::post('/login', [CustomerAuth::class,'login'])->name('login.submit');
Route::post('/logout', [CustomerAuth::class,'logout'])->name('logout');

Route::middleware('auth:customer')->group(function(){
    // Customer hanya bisa lihat produk & tambah ke cart
    Route::get('/products', [ProductController::class,'index']);
    Route::post('/cart/add/{id}', [CartController::class,'add']);
});
