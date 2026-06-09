<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;

Route::controller(FrontendController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/all-scripts', 'all_scripts')->name('all_script.index');
    Route::get('/script-details/{id}', 'scriptDetails')->name('script_details.index');
});


Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('login.index');
    Route::get('/register', 'register')->name('register.index');
    Route::get('/forgot-password', 'forgotPassword')->name('forgot_password.index');
});


Route::controller(CheckoutController::class)->group(function () {
    Route::get('/checkout', 'index')->name('checkout.index');
    Route::get('/cart', 'shopping_cart')->name('shopping_cart.index');
});


Route::controller(ProfileController::class)->group(function () {
    Route::get('profile', 'index')->name('profile.index');
    Route::get('order-list', 'orderList')->name('order_list.index');
    Route::get('password-change', 'passwordChange')->name('password_change.index');
    Route::get('licenses', 'licenses')->name('licenses.index');
});