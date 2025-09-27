<?php

use App\Http\Controllers\PayPalController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\CashAppController;
use Illuminate\Support\Facades\Route;

// Stripe Routes
Route::get('/', [StripeController::class, 'stripeindex'])->name('index');
Route::post('/checkout', [StripeController::class, 'stripecheckout'])->name('checkout');
Route::get('/success', [StripeController::class, 'stripesuccess'])->name('success');

// PayPal Routes
Route::get('/paypal', [PayPalController::class, 'paypalindex'])->name('paypalindex');
Route::post('/createpaypal', [PayPalController::class, 'createpaypal'])->name('createpaypal');
Route::post('/completepaypal', [PayPalController::class, 'completepaypal'])->name('completepaypal');

// Razorpay Routes
Route::post('/createrazorpay', [RazorpayController::class, 'createRazorpayOrder'])->name('createrazorpay');

// Cash App Routes
Route::post('/cashapp/create-payment', [CashAppController::class, 'createCashAppPayment'])->name('cashapp.create');
Route::get('/cashapp/callback', [CashAppController::class, 'cashAppCallback'])->name('cashapp.callback');
