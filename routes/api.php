<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerOrderController;
use App\Http\Controllers\Api\CustomerPaymentController;
use App\Http\Controllers\Api\CustomerTransactionController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::match(['GET', 'POST'], '/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/user', [AuthController::class, 'user'])->name('api.user');

    Route::apiResource('products', ProductController::class)->names([
        'index' => 'api.products.index',
        'store' => 'api.products.store',
        'show' => 'api.products.show',
        'update' => 'api.products.update',
        'destroy' => 'api.products.destroy',
    ]);

    Route::apiResource('categories', CategoryController::class)->names([
        'index' => 'api.categories.index',
        'store' => 'api.categories.store',
        'show' => 'api.categories.show',
        'update' => 'api.categories.update',
        'destroy' => 'api.categories.destroy',
    ]);

    Route::middleware('role:customer')->group(function () {
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('api.orders.index');
        Route::post('/orders', [CustomerOrderController::class, 'store'])->name('api.orders.store');
        Route::patch('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('api.orders.cancel');

        Route::get('/transactions', [CustomerTransactionController::class, 'index'])->name('api.transactions.index');
        Route::get('/transactions/{transaction}', [CustomerTransactionController::class, 'show'])->name('api.transactions.show');

        Route::get('/payments', [CustomerPaymentController::class, 'index'])->name('api.payments.index');
        Route::get('/bank-accounts', [CustomerPaymentController::class, 'bankAccounts'])->name('api.bank-accounts.index');
        Route::post('/payments', [CustomerPaymentController::class, 'store'])->name('api.payments.store');
    });
});
