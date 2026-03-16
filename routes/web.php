<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\ShopController;
use App\Http\Controllers\Front\ProductController;
use App\Http\Controllers\Front\CategoryController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\PageController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\SearchController;
use App\Http\Controllers\Front\SubscriberController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop
Route::get('/shop', [ShopController::class, 'index'])->name('shop');

// Category
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');

// Product
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.removeCoupon');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// Order
Route::get('/order/thank-you/{orderNumber}', [OrderController::class, 'thankYou'])->name('order.thankyou');
Route::get('/track-order', [OrderController::class, 'trackForm'])->name('track.order');
Route::post('/track-order', [OrderController::class, 'track'])->name('track.order.submit')->middleware('throttle:10,1');

// Search
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send')->middleware('throttle:5,1');

// Newsletter
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscriber.store')->middleware('throttle:5,1');

// Review
Route::post('/review/{product}', [App\Http\Controllers\Front\ProductController::class, 'storeReview'])->name('review.store')->middleware('throttle:5,1');

// CMS Pages (keep at bottom to avoid route conflicts)
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
