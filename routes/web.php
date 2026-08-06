<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerTransactionController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\ProductReportController;
use App\Http\Controllers\AdminPosController;
use App\Http\Controllers\QrisPaymentController;

// ===================== GUEST ROUTES =====================

Route::middleware('guest')->group(function () {

    // Admin login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Customer login
    Route::get('/customer/login', [CustomerAuthController::class, 'showLogin'])
        ->name('customer.login');
    Route::post('/customer/login', [CustomerAuthController::class, 'login'])
        ->name('customer.login.process');
});

// ===================== ADMIN ROUTES =====================

Route::middleware(['auth', 'role:admin|admin_penjualan|admin_produk'])->prefix('/admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::prefix('/profile')->name('profile.')->group(function () {
        Route::get('/', [AdminProfileController::class, 'edit'])->name('edit');
        Route::put('/', [AdminProfileController::class, 'update'])->name('update');
        Route::put('/password', [AdminProfileController::class, 'updatePassword'])->name('password');
    });

    Route::prefix('/financial')->name('financial.')->group(function () {
        Route::get('/', [FinancialReportController::class, 'index'])->name('index');
    });

    // ===== PENJUALAN (transactions, orders, payments) =====
    Route::middleware('role:admin|admin_penjualan')->group(function () {
            Route::prefix('/pos')->name('pos.')->group(function () {
            Route::get('/create', [AdminPosController::class, 'create'])->name('create');
            Route::post('/', [AdminPosController::class, 'store'])->name('store');
            Route::post('/scan-barcode', [AdminPosController::class, 'scanBarcode'])->name('scanBarcode');
            Route::get('/{transaction}', [AdminPosController::class, 'show'])->name('show');
            Route::get('/{transaction}/receipt', [AdminPosController::class, 'receipt'])->name('receipt');
        });

        // QRIS Payment Routes
        Route::get('/qris/{transaction}', [QrisPaymentController::class, 'show'])->name('qris.show');
        Route::get('/qris/{transaction}/status', [QrisPaymentController::class, 'checkStatus'])->name('qris.status');
        Route::post('/qris/{transaction}/simulate-paid', [QrisPaymentController::class, 'simulatePaid'])->name('qris.simulatePaid');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
        Route::get('/orders/manage', [OrderController::class, 'manage'])->name('orders.manage');
        Route::patch('/orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
        Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])->name('orders.payment');
        Route::post('/orders/{order}/payment/process', [OrderController::class, 'processPayment'])->name('orders.processPayment');

        Route::prefix('/payments')->name('payments.')->group(function () {
            Route::get('/', [AdminPaymentController::class, 'index'])->name('index');
            Route::patch('/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('verify');
            Route::patch('/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('reject');
            Route::get('/{payment}/receipt', [AdminPaymentController::class, 'receipt'])->name('receipt');
        });

        Route::prefix('/transactions')->name('transactions.')->group(function () {
            Route::get('/', [AdminTransactionController::class, 'index'])->name('index');
            Route::get('/{transaction}', [AdminTransactionController::class, 'show'])->name('show');
            Route::patch('/{transaction}/confirm', [AdminTransactionController::class, 'confirm'])->name('confirm');
            Route::patch('/{transaction}/cancel', [AdminTransactionController::class, 'cancel'])->name('cancel');
        });
    });

    // ===== PRODUK (products, distributors, suppliers, members, stock in) =====
    Route::middleware('role:admin|admin_produk')->group(function () {
        Route::get('/products/report', [ProductReportController::class, 'index'])->name('products.report');
        Route::get('/products/report/all', [ProductReportController::class, 'all'])->name('products.report.all');
        Route::get('/products/report/daily/pdf', [ProductReportController::class, 'exportDailyPdf'])->name('products.report.daily.pdf');
        Route::get('/products/report/daily/excel', [ProductReportController::class, 'exportDailyExcel'])->name('products.report.daily.excel');
        Route::get('/products/report/all/pdf', [ProductReportController::class, 'exportAllPdf'])->name('products.report.all.pdf');
        Route::get('/products/report/all/excel', [ProductReportController::class, 'exportAllExcel'])->name('products.report.all.excel');
        Route::resource('products', ProductController::class);
        Route::resource('distributors', DistributorController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('members', MemberController::class);
    });

    // ===== SUPER ADMIN ONLY (users & activities) =====
    Route::middleware('role:admin')->group(function () {
        Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
        Route::prefix('/users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
            Route::patch('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('resetPassword');
        });
    });
});

// ===================== CUSTOMER ROUTES =====================

Route::middleware(['auth', 'role:customer'])->prefix('/customer')->name('customer.')->group(function () {

    Route::get('/dashboard', [CustomerAuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/logout', [CustomerAuthController::class, 'logout'])
        ->name('logout');

    Route::get('/products', [CustomerOrderController::class, 'products'])
        ->name('products');

    Route::prefix('/cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add', [CartController::class, 'add'])->name('add');
        Route::post('/update', [CartController::class, 'update'])->name('update');
        Route::post('/remove/{id}', [CartController::class, 'remove'])->name('remove');
        Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    });

    Route::post('/orders', [CustomerOrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders', [CustomerOrderController::class, 'orders'])
        ->name('orders');

    Route::patch('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])
        ->name('orders.cancel');

    Route::prefix('/transactions')->name('transactions.')->group(function () {
        Route::get('/', [CustomerTransactionController::class, 'index'])->name('index');
        Route::get('/{transaction}', [CustomerTransactionController::class, 'show'])->name('show');
        Route::get('/{transaction}/pay', [CustomerTransactionController::class, 'pay'])->name('pay');
        Route::post('/payments', [CustomerTransactionController::class, 'storePayment'])->name('storePayment');
        Route::get('/{transaction}/receipt', [CustomerTransactionController::class, 'receipt'])->name('receipt');
    });

    Route::prefix('/payments')->name('payments.')->group(function () {
        Route::get('/', [CustomerPaymentController::class, 'index'])->name('index');
        Route::get('/create/{order}', [CustomerPaymentController::class, 'create'])->name('create');
        Route::post('/', [CustomerPaymentController::class, 'store'])->name('store');
        Route::get('/{payment}/receipt', [CustomerPaymentController::class, 'receipt'])->name('receipt');
    });

    Route::prefix('/profile')->name('profile.')->group(function () {
        Route::get('/', [CustomerProfileController::class, 'edit'])->name('edit');
        Route::put('/', [CustomerProfileController::class, 'update'])->name('update');
    });
});

// ===================== REDIRECTS =====================

Route::redirect('/', '/login')->name('home');
