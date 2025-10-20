<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('dashboard', UserController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
});

Route::middleware(['auth', 'verified', 'role:seller'])->group(function(){
    Route::resource('produk', ProdukController::class);
    Route::resource('seller', SellerController::class);
    Route::get('/seller/orders', [SellerController::class, 'orders'])->name('seller.orders');
    Route::patch('/seller/orders/{id}/accept', [SellerController::class, 'acceptOrder'])->name('seller.acceptOrder');
    Route::patch('/seller/orders/{id}/decline', [SellerController::class, 'declineOrder'])->name('seller.declineOrder');
});

Route::middleware(['auth', 'verified', 'role:seller'])->group(function(){
    Route::resource('produk', ProdukController::class);
    Route::resource('seller', SellerController::class);
});

require __DIR__.'/auth.php';

