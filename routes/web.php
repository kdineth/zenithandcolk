<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// Controllers
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\UserLoginController;

// Models used in /test
use App\Models\{
    User, Product, Tag, Cart, CartItem, Order, OrderItem,
    Review, WishlistItem, Media, Address, Payment
};

/*
|--------------------------------------------------------------------------
| Public Home Page
|--------------------------------------------------------------------------
*/
Route::view('/', 'public.home')->name('home');

/*
|--------------------------------------------------------------------------
| Diagnostics Route (returns data from multiple models)
|--------------------------------------------------------------------------
*/
Route::get('/test', function () {
    $product = Product::with([
        'tags:id,name,slug',
        'media:id,product_id,path,is_primary,position',
        'reviews:id,product_id,user_id,rating,comment'
    ])->latest('id')->first();

    $cart = Cart::with([
        'user:id,name,email',
        'items.product:id,name,sku,price'
    ])->latest('id')->first();

    $order = Order::with([
        'items:id,order_id,product_id,product_name,unit_price,quantity,line_total',
        'payments:id,order_id,amount,method,status,transaction_id'
    ])->latest('id')->first();

    $user = User::with([
        'wishlistItems.product:id,name,sku,price'
    ])->where('role', 'user')->latest('id')->first();

    $orderAddress = Address::whereNotNull('order_id')->latest('id')->first();

    $counts = [
        'users'        => User::count(),
        'products'     => Product::count(),
        'tags'         => Tag::count(),
        'product_tag'  => DB::table('product_tag')->count(),
        'carts'        => Cart::count(),
        'cart_items'   => CartItem::count(),
        'orders'       => Order::count(),
        'order_items'  => OrderItem::count(),
        'payments'     => Payment::count(),
        'reviews'      => Review::count(),
        'wishlists'    => WishlistItem::count(),
        'media'        => Media::count(),
        'addresses'    => Address::count(),
    ];

    return response()->json([
        'ok'            => true,
        'counts'        => $counts,
        'sample_product'=> $product,
        'sample_cart'   => $cart,
        'sample_order'  => $order,
        'sample_user'   => $user,
        'order_address' => $orderAddress,
    ]);
})->name('test');

/*
|--------------------------------------------------------------------------
| USER AUTH FLOW
|--------------------------------------------------------------------------
*/
// Show login/register pages (only for guests)
Route::middleware('guest')->group(function () {
    Route::get('/login', [UserLoginController::class, 'create'])->name('user.login');          // GET form
    Route::post('/login', [UserLoginController::class, 'store'])->name('user.login.submit');  // POST submit
    // If you also have a custom register:
    // Route::get('/register', [UserRegisterController::class, 'create'])->name('user.register');
    // Route::post('/register', [UserRegisterController::class, 'store'])->name('user.register.submit');
});

// User dashboard (requires auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [UserLoginController::class, 'destroy'])->name('user.logout');
});

/*
|--------------------------------------------------------------------------
| ADMIN AUTH FLOW
|--------------------------------------------------------------------------
*/
// Admin login pages (only for guests)
Route::middleware('guest')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'create'])->name('login');           // GET form
    Route::post('/login', [AdminLoginController::class, 'store'])->name('login.submit');   // POST submit
});

// Admin area (auth + admin middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AdminLoginController::class, 'destroy'])->name('logout');

    // As you build modules, add them here:
    // Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    // Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)->only(['index','show','update']);
    // Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    // Route::get('reviews', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('reviews.index');
    // Route::get('wishlist', [\App\Http\Controllers\Admin\WishlistController::class, 'index'])->name('wishlist.index');
    // Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
});

Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');

    // TEMP view routes (we’ll replace with controllers later)
    Route::view('/products',  'admin/products/index')->name('products.index');
    Route::view('/orders',    'admin/orders/index')->name('orders.index');
    Route::view('/users',     'admin/users/index')->name('users.index');
    Route::view('/reviews',   'admin/reviews/index')->name('reviews.index');
    Route::view('/wishlist',  'admin/wishlist/index')->name('wishlist.index');
});

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\OtpMail;

Route::get('/mail-test-raw', function () {
    try {
        Log::info('[MAIL-TEST-RAW] starting');
        Mail::raw('Raw test body', function ($m) {
            $m->to('YOUR@EMAIL.COM')->subject('Raw Mail Test');
        });
        Log::info('[MAIL-TEST-RAW] completed');
        return 'Raw mail attempted. Check storage/logs/laravel.log';
    } catch (\Throwable $e) {
        Log::error('[MAIL-TEST-RAW] error '.$e->getMessage());
        return 'Error: '.$e->getMessage();
    }
});

Route::get('/mail-test-otp', function () {
    try {
        Log::info('[MAIL-TEST-OTP] starting');
        Mail::to('YOUR@EMAIL.COM')->send(new OtpMail('123456', 10, null));
        Log::info('[MAIL-TEST-OTP] completed');
        return 'OtpMail attempted. Check storage/logs/laravel.log';
    } catch (\Throwable $e) {
        Log::error('[MAIL-TEST-OTP] error '.$e->getMessage());
        return 'Error: '.$e->getMessage();
    }
});
