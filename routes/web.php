<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrdController;
use App\Http\Controllers\frontend\ProductsController;
use App\Http\Controllers\frontend\CartController;
use App\Http\Controllers\frontend\CheckoutController;
use App\Http\Controllers\frontend\OrderController;
use App\Http\Controllers\frontend\ShopController;
use App\Http\Controllers\frontend\BestsellerController;
use App\Http\Controllers\frontend\ContactController;
use App\Http\Controllers\frontend\CatController;


Route::get('/', function () {
    return view('frontend.home');
})->name('home');

//frontend
Route::get('/', [HomeController::class, 'products'])->name('home');
//single product
Route::get('/single/{slug}',[ProductsController::class, 'show'])->name('product.show');

//category product single show
Route::get('/category/{slug}', [ProductsController::class, 'category'])->name('category.show');

//cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
//check out
Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order-success', function () {
    return view('frontend.pages.order-success');
})->name('order.success');

//order check
Route::get('/my_orders', [OrderController::class, 'index'])->middleware('auth')->name('my-orders');
Route::get('/my-order/{id}', [OrderController::class, 'show'])->middleware('auth')->name('order.details');
//shop
Route::get('shop', [ShopController::class, 'index'])->name('shop.index');
//bestseller
Route::get('bestseller', [BestsellerController::class, 'index'])->name('bestseller');
//error
Route::get('404',[BestsellerController::class, 'error'])->name('error');
//contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact-store', [ContactController::class, 'store'])->name('contact.store');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.send');
//category show topbar
Route::get('/search', [HomeController::class, 'search'])->name('search');
//category search
Route::get('/category/{slug}', [CatController::class, 'show'])->name('category.show');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


//admin
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('dashboard',[AdminController::class,'admin'])->name('admin.dashboard');

    //category
    Route::resource('categories',CategoryController::class);
    Route::resource('products',ProductController::class);
    //order
   Route::resource('orders',OrdController::class);
   //report
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

});
//for user
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';
