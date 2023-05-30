<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SellerController;
use App\Http\Middleware\AuthAdmin;
use App\Http\Middleware\AuthSeller;
use App\Http\Middleware\AuthUser;
use Illuminate\Support\Facades\Route;


// use PDF;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



 

 

/**
 * routes Front 
 */

Route::get('front/login/user',[App\Http\Controllers\Front\AuthController::class,'showlogin'])->name('front.login.user');
Route::post('front/login/user',[App\Http\Controllers\Front\AuthController::class,'login']);
Route::get('front/register/user',[App\Http\Controllers\Front\AuthController::class,'showRegister'])->name('front.register.user');
Route::post('front/register/user',[App\Http\Controllers\Front\AuthController::class,'register']);
Route::get('front/logout/user',[App\Http\Controllers\Front\AuthController::class,'logout'])->name('front.logout.user');

Route::group([
    'prefix' => 'front',
    'as' => 'front.'
], function() {
    Route::get('/index',[HomeController::class,'index'])->name('home');
    Route::get('/cart', [CartController::class, 'index'])->name('cart')->middleware(AuthUser::class);
    Route::post('/cart', [CartController::class, 'store'])->middleware(AuthUser::class);
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->middleware(AuthUser::class)->name('cart.destroy');
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout')->middleware(AuthUser::class);
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware(AuthUser::class);
    Route::get('/category/{id}',[HomeController::class,'show'])->name('category.show');
    Route::resource('products',App\Http\Controllers\Front\ProductsController::class);
    Route::resource('profiles',App\Http\Controllers\Front\ProfileController::class);
    Route::resource('orders',App\Http\Controllers\Front\OrderController::class);
    Route::resource('wishlist',App\Http\Controllers\Front\WishlistController::class);
    Route::resource('sellers',App\Http\Controllers\Front\SellerController::class);
});




/**
 * routes Admin 
 */

Route::get('admin/login/',[AuthController::class,'showlogin'])->name('admin.login');
Route::post('admin/login',[AuthController::class,'login']);
Route::get('admin/register',[AuthController::class,'showRegister'])->name('admin.register');
Route::post('admin/register',[AuthController::class,'register']);
Route::get('admin/logout',[AuthController::class,'logout'])->name('admin.logout');

Route::middleware([AuthAdmin::class])->group(function () {
    Route::resources([
        'products' => ProductController::class,
        'categories' => CategoryController::class,
        'orders' => OrderController::class,
        'customers' => CustomerController::class,
        'sellers' => SellerController::class,
        'dashboards' => DashboardController::class
    ]);
});


