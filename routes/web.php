<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IklanController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\MitraKeuanganController;
use App\Http\Controllers\MitraRekeningController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function() {
  Route::get('/login', [AuthController::class, 'login'])->name('login');
  Route::post('/login', [AuthController::class, 'login_user'])->name('auth.user');
  Route::get('/registrasi', [AuthController::class, 'registrasi_user'])->name('user.registrasi');
  Route::post('/registrasi', [AuthController::class, 'post_registrasi_user'])->name('user.signUp');
});

Route::middleware('guest:mitra')->group(function(){
  Route::get('/login_mitra', [AuthController::class, 'login_mitra'])->name('mitra.login');
  Route::get('/registrasi_mitra', [AuthController::class, 'registrasi_mitra'])->name('mitra.registrasi');
  Route::post('/registrasi_mitra', [AuthController::class, 'post_registrasi_mitra'])->name('mitra.signUp');
  Route::post('/login_mitra', [AuthController::class, 'post_login_mitra'])->name('mitra.signIn');
});

Route::get('/', function () {
  if (Auth::guard('web')->check()) {
    return redirect()->route('home.index');
  }
  if (Auth::guard('mitra')->check()) {
    return redirect()->route('mitra.dashboard');
  }
  return redirect()->route('login');
})->name('home');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth:mitra')->group(function () {
  Route::get('/mitra_dashboard', [DashboardController::class, 'mitra_index'])->name('mitra.dashboard');
  
  Route::resource('/products_mitra', ProductController::class);
  Route::resource('/orders_mitra', OrderController::class);
  Route::resource('/transactions_mitra', TransaksiController::class);
  Route::resource('/accounts_mitra', MitraController::class);
  Route::resource('/iklans_mitra', IklanController::class);
  Route::resource('/mitra_rekening', MitraRekeningController::class);
  Route::resource('/mitra_penarikan', MitraKeuanganController::class);
});

Route::middleware('auth:web')->group(function() {
  // Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
  Route::get('/user/home', [DashboardController::class, 'user_home_index'])->name('home.index');
  Route::get('/user/product', [DashboardController::class, 'user_product'])->name('user.product');
  
  Route::post('/user/cart/{product_id}', [DashboardController::class, 'user_add_cart'])->name('add.cart');
  Route::delete('/user/cart/{product_id}', [DashboardController::class, 'user_delete_cart'])->name('delete.cart');
  Route::post('/cart/update-qty', [DashboardController::class, 'updateQty'])->name('cart.updateQty');
  Route::get('/user/cart', [DashboardController::class, 'user_cart'])->name('user.cart');
  
  Route::post('/user/order/{product_id}', [DashboardController::class, 'user_add_order'])->name('add.order');
  
  Route::post('/user/cartCheckout', [DashboardController::class, 'user_cartCheckout'])->name('user.cartCheckout');
  Route::post('/user/checkout-gateway/{orderId}', [DashboardController::class, 'payOrder'])->name('checkout.gateway');
  Route::post('/user/payorder/{orderId}', [DashboardController::class, 'payOrder'])->name('user.payorder');
  Route::get('/user/order-process/{orderId}', [DashboardController::class, 'user_order_process'])->name('user.order.process');
  
  Route::get('/user/orders', [UserOrderController::class, 'index'])->name('user.order.index');
  Route::get('/user/transaksi', [UserOrderController::class, 'transaksi'])->name('user.transaksi');
  Route::get('/user/order/{orderId}', [UserOrderController::class, 'user_order'])->name('user.order');
  Route::post('/user/checkout/{orderId}', [UserOrderController::class, 'user_checkout'])->name('user.checkout');

  Route::get('/user/profile', [UserProfileController::class, 'edit'])->name('user.profile.edit');
  Route::put('/user/profile', [UserProfileController::class, 'update'])->name('user.profile.update');
});