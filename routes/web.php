<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\productController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Card;
Route::get('/prods', [productController::class, 'index'])->name('product');
Route::get('/prods/{id}/show', [productController::class, 'show'])->name('product.show');
Route::get('/create', [productController::class, 'create'])->name('product.form');
Route::post('/store', [productController::class, 'store'])->name('product.add');
Route::get('/prods/{id}/del', [productController::class, 'del'])->name('product.del');
Route::get('/prods/{id}/edit', [productController::class, 'edit'])->name('product.edit');
Route::post('/prods/update', [productController::class, 'update'])->name('product.update');
Route::get('/prods/search', [productController::class, 'search'])->name('product.search');
Route::post('/login', [AuthController::class, 'login']) ->name('auth.login');
Route::get('/login', [AuthController::class, 'show']) ->name('auth.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register.form');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
Route::get('/cart/show', [Card::class, 'showCart'])->name('cart.show');
Route::post('/cart/add', [Card::class, 'addToCart'])->name('cart.add');
Route::get('/cart/delete/{id}', [Card::class, 'delete'])->name('cart.delete');
Route::get('/order', [Card::class, 'order'])->name('cart.order');
//Route::get('/cart/pdf', [Card::class, 'pdf'])->name('cart.pdf');

?>
