<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\ProductsController;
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



 

 
// Route::get('/product/{id}',[HomeController::class,'show'])->name('category.show');

Route::get('front/login/user',[AuthController::class,'showlogin'])->name('front.login.user');
Route::post('front/login/user',[AuthController::class,'login']);
Route::get('front/register/user',[AuthController::class,'showRegister'])->name('front.register.user');
Route::post('front/register/user',[AuthController::class,'register']);
Route::get('front/logout/user',[AuthController::class,'logout'])->name('front.logout.user');

// Route::view('front/auth/user','Front.auth.login')->name('auth.user');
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
});



Route::resources([
    'products' => ProductController::class,
    'categories' => CategoryController::class,
    // 'roles' => RolesController::class, 
    // 'users' => UsersController::class,
    // 'admins' => AdminsController::class,
]);


 

// Route::resource()