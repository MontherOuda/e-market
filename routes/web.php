<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\SellerController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CategoryController as FrontCategoryController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\CurrencyConverterController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\OrderController as FrontOrderController;
use App\Http\Controllers\Front\ProductsController;
use App\Http\Controllers\Front\ProfileController;
use App\Http\Controllers\Front\SellerController as FrontSellerController;
use App\Http\Controllers\Front\SupportTicketController as FrontSupportTicketController;
use App\Http\Controllers\Front\WishlistController;
use App\Http\Controllers\ProductRatingController;
use App\Http\Middleware\AuthUser;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => 'guest',
], function () {
    Route::get('/login', [AuthController::class, 'showlogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/register/seller', [App\Http\Controllers\Admin\AuthController::class, 'register'])->name('register.seller');
});

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'as' => 'front.',
], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/front/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/front/cart', [CartController::class, 'store']);
    Route::delete('/front/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/front/checkout', [CheckoutController::class, 'create'])->name('checkout')->middleware(AuthUser::class);
    Route::post('/front/checkout', [CheckoutController::class, 'store'])->middleware(AuthUser::class);
    Route::get('/front/category/{id}', [HomeController::class, 'show'])->name('category.show');
    Route::get('/front/products/search', [ProductsController::class, 'search'])->name('products.search');
    Route::resource('/front/products', ProductsController::class);
    Route::resource('/front/categories', FrontCategoryController::class);
    Route::resource('/front/profiles', ProfileController::class);
    Route::resource('/front/orders', FrontOrderController::class);
    Route::resource('/front/wishlist', WishlistController::class);
    Route::resource('/front/sellers', FrontSellerController::class);
    Route::resource('/front/tickets', FrontSupportTicketController::class);
});

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
], function () {
    Route::post('products/{product}/rate', [ProductRatingController::class, 'rate'])->name('rate.product')->middleware(AuthUser::class);
    Route::post('currency', [CurrencyConverterController::class, 'store'])->name('currency.store');
    Route::view('/directions', 'pages.directions')->name('directions');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout/seller', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout.seller');
});

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
], function () {
    Route::resources([
        'products' => ProductController::class,
        'categories' => CategoryController::class,
        'orders' => OrderController::class,
        'customers' => CustomerController::class,
        'sellers' => SellerController::class,
        'dashboards' => DashboardController::class,
        'tickets' => SupportTicketController::class,
        'roles' => RolesController::class,
    ]);
});
