<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeletedItemController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// ---------- Public store (products come from the database) ----------
Route::get('/', [ShopController::class, 'home'])->name('shop.home');
Route::redirect('/shop', '/#products');

// ---------- Login ----------
Route::view('login', 'auth.login')->middleware('guest')->name('login');
Route::post('login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:5,1'])->name('login.store');
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Admin dashboard ----------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except('show');
    Route::get('sales', [SaleController::class, 'index'])->name('sales.index');
    Route::post('sales', [SaleController::class, 'store'])->name('sales.store');
    Route::resource('users', UserController::class)->except('show')->middleware('can:superadmin');
    Route::get('deleted', [DeletedItemController::class, 'index'])->name('deleted.index');
    Route::post('deleted/{deletedItem}/restore', [DeletedItemController::class, 'restore'])->name('deleted.restore');
    Route::view('profile', 'admin.profile')->name('profile');
    Route::put('profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});
