<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

// Guest admin routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Protected admin routes
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Products
    Route::resource('products', ProductController::class)->names('admin.products');
    Route::delete('products/image/{id}', [ProductController::class, 'deleteImage'])->name('admin.products.deleteImage');

    // Categories
    Route::resource('categories', CategoryController::class)->names('admin.categories');

    // Orders
    Route::get('orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::delete('orders/{id}', [OrderController::class, 'destroy'])->name('admin.orders.destroy');

    // Coupons
    Route::resource('coupons', CouponController::class)->names('admin.coupons');

    // Sliders
    Route::resource('sliders', SliderController::class)->names('admin.sliders');

    // Pages
    Route::resource('pages', PageController::class)->names('admin.pages');

    // Reviews
    Route::get('reviews', [ReviewController::class, 'index'])->name('admin.reviews.index');
    Route::patch('reviews/{id}/approve', [ReviewController::class, 'approve'])->name('admin.reviews.approve');
    Route::delete('reviews/{id}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');

    // Subscribers
    Route::get('subscribers', [SubscriberController::class, 'index'])->name('admin.subscribers.index');
    Route::get('subscribers/export', [SubscriberController::class, 'export'])->name('admin.subscribers.export');
    Route::delete('subscribers/{id}', [SubscriberController::class, 'destroy'])->name('admin.subscribers.destroy');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('admin.settings');
    Route::post('settings', [SettingController::class, 'update'])->name('admin.settings.update');
});
