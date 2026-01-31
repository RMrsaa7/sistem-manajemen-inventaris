<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\DashboardController;



Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::resource('sales', SaleController::class);
Route::resource('purchases', PurchaseController::class);
Route::get('/persediaan', [InventoryController::class, 'index'])->name('inventory.index');
Route::get('/persediaan/{product}', [InventoryController::class, 'show'])->name('inventory.show');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/panduan', function () {
    return view('panduan');
})->name('panduan');






