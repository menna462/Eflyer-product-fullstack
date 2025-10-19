<?php

use App\Http\Controllers\backend\BackendController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\frontend\FrontendController;
use App\Http\Controllers\FrontendCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductimagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PaypalController;


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware('CheckAdmain')->group(function () {

    Route::get('/admin', [BackendController::class, 'admin'])->name('admin');
    Route::get('/backend/users', [UserController::class, 'index'])->name('users');
    Route::get('/backend/product', [ProductController::class, 'index'])->name('product');
    Route::get('/backend/categories', [CategoryController::class, 'index'])->name('category');
    Route::get('/backend/productimg', [ProductimagesController::class, 'index'])->name('productimages');

    // user table
    Route::get('/user/show/{id}', [UserController::class, 'show'])->name('user.show');
    Route::get('/user/delete/{id}', [UserController::class, 'destroy'])->name('user.delete');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/update', [UserController::class, 'update'])->name('user.update');

    // product table
    Route::get('/product/show/{id}', [ProductController::class, 'show'])->name('product.show');
    Route::get('/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.delete');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/update', [ProductController::class, 'update'])->name('product.update');

    // categories table
    Route::get('/categories/show/{id}', [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/categories/delete/{id}', [CategoryController::class, 'destroy'])->name('categories.delete');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::post('/categories/update', [CategoryController::class, 'update'])->name('categories.update');

    // imges
    Route::get('/productimg/delete/{id}', [ProductimagesController::class, 'destroy'])->name('productimg.delete');
    Route::get('/productimg/create', [ProductimagesController::class, 'create'])->name('productimg.create');
    Route::post('/productimg/store', [ProductimagesController::class, 'store'])->name('productimg.store');
    Route::get('/productimg/edit/{id}', [ProductimagesController::class, 'edit'])->name('productimg.edit');
    Route::post('/productimg/update', [ProductimagesController::class, 'update'])->name('productimg.update');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', [FrontendController::class, 'index'])->name('home');;
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/about', [FrontendController::class, 'about'])->name('about.page');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact.page');
Route::get('/category/{id}', [FrontendCategoryController::class, 'show'])->name('category.products');
Route::get('/search', [SearchController::class, 'search'])->name('search');

Route::post('paypal', [PaypalController::class, 'paypal'])->name('paypal');
Route::get('success', [PaypalController::class, 'success'])->name('success');
Route::get('cancel', [PaypalController::class, 'cancel'])->name('cancel');

require __DIR__ . '/auth.php';
