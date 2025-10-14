<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FirstController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Models\Cart;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Public Routes (متاحة للجميع)
|--------------------------------------------------------------------------
*/
Route::get('/', [FirstController::class, 'MainPage'])->name('home');
Route::get('/reviews', [FirstController::class, 'reviews'])->name('reviews');
Route::post('/storereview', [FirstController::class, 'storereview'])->name('storereview');
Route::post('/search', [ProductController::class, 'search'])->name('search');

/*
|--------------------------------------------------------------------------
| Products Routes
|--------------------------------------------------------------------------
*/
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
    Route::get('/table', [ProductController::class, 'ProductTable'])->name('table');
    Route::get('/single-product/{productid}', [ProductController::class, 'showProduct'])->name('singleproduct');

});

    Route::get('products/AddImages/{productid}', [ProductController::class, 'AddProductImages'])->name('AddImages');
    Route::delete('products/photos/{id}', [ProductController::class, 'destroyproductphoto'])->name('destroyproductphoto');
    Route::post('/products/{productid}/photos', [ProductController::class, 'storeProductPhoto'])->name('products.storephoto');

/*
|--------------------------------------------------------------------------
| Categories Routes
|--------------------------------------------------------------------------
*/
Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [FirstController::class, 'GetAllCategorywithProducts'])->name('index');
    Route::get('/{catid}/products', [FirstController::class, 'GetCategoryProducts'])->name('products');
});

/*
|--------------------------------------------------------------------------
| Cart Routes
|--------------------------------------------------------------------------
*/
Route::prefix('cart')->middleware('auth')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'cart'])->name('index');
    Route::delete('/{id}', [CartController::class, 'remove'])->name('remove');
    Route::get('/add/{productid}', function ($productid) {
        $user_id = Auth::id();

        $cartItem = Cart::where('user_id', $user_id)
            ->where('product_id', $productid)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            Cart::create([
                'product_id' => $productid,
                'user_id' => $user_id,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('cart.index');
    })->name('add');
});


