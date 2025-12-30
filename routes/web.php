<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::get('categories', [AdminController::class, 'index'])->name('categories.index');
Route::get('categories/create', [AdminController::class, 'create'])->name('categories.create');
Route::post('categories', [AdminController::class, 'store'])->name('categories.store');
Route::get('categories/{id}', [AdminController::class, 'show'])->name('categories.show');
Route::get('categories/{id}/edit', [AdminController::class, 'edit'])->name('categories.edit');
Route::put('categories/{id}', [AdminController::class, 'update'])->name('categories.update');
Route::delete('categories/{id}', [AdminController::class, 'destroy'])->name('categories.destroy');

Route::get('products', [ProductController::class, 'listProducts'])->name('products.list');
Route::get('products/create', [ProductController::class, 'showCreateForm'])->name('products.create');
Route::post('products', [ProductController::class, 'saveNewProduct'])->name('products.store');
Route::get('products/{id}/edit', [ProductController::class, 'showEditForm'])->name('products.edit');
Route::put('products/{id}', [ProductController::class, 'updateProduct'])->name('products.update');
Route::delete('products/{id}', [ProductController::class, 'deleteProduct'])->name('products.destroy');


Route::get('shop', [UserController::class, 'shop'])->name('shop');
Route::get('about', [UserController::class, 'about'])->name('about');

Route::post('/cart/add', [UserController::class, 'addToCart'])->name('cart.add');

Route::get('/cart-count', [UserController::class, 'cartCount'])->name('cart.count');
Route::get('/viewcart', [UserController::class, 'viewCart'])->name('viewcart');


Route::get('/checkout', [UserController::class, 'checkout'])->name('checkout');
Route::post('/place-order', [UserController::class, 'placeOrder'])->name('place.order');






