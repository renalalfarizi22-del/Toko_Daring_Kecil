<?php

use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{id}', [ProductController::class, 'show'])->whereNumber('id')->name('products.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/akun', fn () => view('account.profile'))->name('account.profile');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/buat', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/pesanan/buat', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan/{id}', [OrderController::class, 'show'])->whereNumber('id')->name('orders.show');
    Route::get('/pesanan/{id}/edit', [OrderController::class, 'edit'])->whereNumber('id')->name('orders.edit');
    Route::match(['post', 'put'], '/pesanan/{id}/edit', [OrderController::class, 'update'])->whereNumber('id')->name('orders.update');
    Route::match(['post', 'delete'], '/pesanan/{id}/batal', [OrderController::class, 'destroy'])->whereNumber('id')->name('orders.destroy');
});

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/admin/panel', fn () => response('Panel Admin TokoAman', 200))->name('admin.panel');

    Route::get('/admin/produk', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::post('/admin/produk', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/produk/{id}/edit', [AdminProductController::class, 'edit'])->whereNumber('id')->name('admin.products.edit');
    Route::match(['post', 'put'], '/admin/produk/{id}/edit', [AdminProductController::class, 'update'])->whereNumber('id')->name('admin.products.update');
    Route::match(['post', 'delete'], '/admin/produk/{id}/hapus', [AdminProductController::class, 'destroy'])->whereNumber('id')->name('admin.products.destroy');

    Route::get('/admin/pesanan', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::post('/admin/pesanan', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update');
});
