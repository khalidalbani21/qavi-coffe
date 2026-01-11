<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;

// Frontend Routes
Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/location', [FrontController::class, 'location'])->name('front.location');

// Cart Routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'addToCart'])->name('add');
    Route::post('/remove', [CartController::class, 'removeFromCart'])->name('remove');
    Route::post('/update-quantity', [CartController::class, 'updateCartQuantity'])->name('update.quantity');
});

// Checkout Routes
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/process', [CheckoutController::class, 'process'])->name('process');
    Route::get('/qris-payment', function () {
        // QRIS Payment Page
        return view('front.qris_payment');
    })->name('qris.payment');
    Route::post('/confirm-payment', [CheckoutController::class, 'confirmPayment'])->name('confirm');
});

Route::post('/midtrans/notification', [CheckoutController::class, 'notification'])->name('midtrans.notification');

// Review Routes
Route::prefix('review')->name('review.')->group(function () {
    Route::get('/get', [ReviewController::class, 'getReviews'])->name('get');
    Route::post('/submit', [ReviewController::class, 'submitReview'])->name('submit');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'loginProcess'])->name('login.process');
    
    // Register Routes
    Route::get('/register', [AdminController::class, 'register'])->name('register');
    Route::post('/register', [AdminController::class, 'registerProcess'])->name('register.process');
    
    Route::middleware([\App\Http\Middleware\AdminAuth::class])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
        Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
        
        // Categories
        Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
        Route::post('/categories/add', [AdminController::class, 'addCategory'])->name('categories.add');
        Route::get('/categories/edit/{id}', [AdminController::class, 'editCategory'])->name('categories.edit');
        Route::post('/categories/update/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/delete/{id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
        
        // Products
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::get('/products/add', [AdminController::class, 'addProduct'])->name('products.add');
        Route::post('/products/store', [AdminController::class, 'storeProduct'])->name('products.store');
        Route::get('/products/edit/{id}', [AdminController::class, 'editProduct'])->name('products.edit');
        Route::post('/products/update/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');
        
        // Transactions
        Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
        Route::post('/transactions/update-status', [AdminController::class, 'updateTransactionStatus'])->name('transactions.update-status');

        // polling endpoint untuk status realtime (AJAX)
        Route::get('/transactions/status', [AdminController::class, 'transactionsStatus'])->name('transactions.status');
    });
});