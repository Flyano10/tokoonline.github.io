<?php

use App\Livewire\Admin\Category\CategoryIndex;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Product\ProductIndex;
use App\Livewire\Admin\Product\ProductUpdate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CatalogController;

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

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route untuk produk (public)
Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->name('products.index');

// Route untuk kontak
Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact');

// Route untuk keranjang
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('carts.index');

// Route untuk wishlist
Route::get('/wishlist', function () {
    return view('themes.default.wishlist.index');
})->name('wishlist.index');

Route::middleware(['auth'])->group(function() {
    // Wishlist routes
    Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::post('/wishlist/move-to-cart', [WishlistController::class, 'moveToCart'])->name('wishlist.moveToCart');
});

ROute::middleware(['auth'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', Dashboard::class)->name('dashboard.index');
    Route::get('/categories', CategoryIndex::class)->name('categories.index');
    Route::get('/products', ProductIndex::class)->name('products.index');
    Route::get('/products/{id}/edit', ProductUpdate::class)->name('products.update');
});

// Route untuk fitur pesanan
Route::middleware(['auth'])->group(function() {
    Route::resource('orders', App\Http\Controllers\OrderController::class);
});

Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/api/products', [CatalogController::class, 'getProducts'])->name('api.products');
Route::get('/api/categories', [CatalogController::class, 'getCategories'])->name('api.categories');
