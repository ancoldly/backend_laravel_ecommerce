<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    UserController,
    CategoryController,
    ProductController,
    CartController,
    WishlistController,
    DiscountController
};

// -----------------------------
// Public Routes
// -----------------------------

// Routes Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

//Routes categories (Public)
Route::prefix('categories')->controller(CategoryController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show');
});

//Routes products (Public)
Route::prefix('products')->controller(ProductController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show');
});

//Routes discounts (Public)
Route::prefix('discounts')->controller(DiscountController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show');
});

// -----------------------------
// Authenticated Routes (sanctum)
// -----------------------------

Route::middleware('auth:sanctum')->group(function () {

    // Routes logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Routes user profile
    Route::prefix('user')->controller(UserController::class)->group(function () {
        // Routes get profile
        Route::get('/profile', 'getProfile');
        // Routes update user
        Route::put('/update', 'updateProfile');
        // Routes change password
        Route::put('/change-password', 'changePassword');
    });

    // Routes wishlist
    Route::prefix('wishlist')->controller(WishlistController::class)->group(function () {
        // Routes get wishlist items
        Route::get('/', 'getWishlistItems');
        // Routes add product to wishlist
        Route::post('/add', 'addToWishlist');
        // Routes remove product from wishlist
        Route::delete('/delete/{id}', 'deleteFromWishlist');
    });

    // Routes cart
    Route::prefix('cart')->controller(CartController::class)->group(function () {
        //Routes get cart items
        Route::get('/', 'getCartItems');
        //Routes add product to cart
        Route::post('/add', 'addToCart');
        //Routes update cart item quantity
        Route::put('/update/{id}', 'updateCartItem');
        //Routes remove item from cart
        Route::delete('/delete/{id}', 'deleteCartItem');
        //Routes clear cart
        Route::delete('/clear', 'clearCart');
    });

    // All routes for admin to manage users
    Route::middleware('role:admin')->group(function () {

        //Routes users by admin
        Route::prefix('users')->controller(UserController::class)->group(function () {
            // Routes get all users
            Route::get('/', 'index');
            // Routes get user by id
            Route::get('/{id}', 'show');
            // Routes update user by admin
            Route::put('/update/{id}', 'update');
            // Routes delete user by admin
            Route::delete('/delete/{id}', 'delete');
        });

        // Routes categories
        Route::prefix('categories')->controller(CategoryController::class)->group(function () {
            // Routes create new category by admin
            Route::post('/add', 'store');
            // Routes update category by admin
            Route::put('/update/{id}', 'update');
            // Routes delete category by admin
            Route::delete('/delete/{id}', 'delete');
        });

        // Routes products
        Route::prefix('products')->controller(ProductController::class)->group(function () {
            // Routes create new product by admin
            Route::post('/add', 'store');
            // Routes update product by admin
            Route::put('/update/{id}', 'update');
            // Routes delete product by admin
            Route::delete('/delete/{id}', 'delete');
        });

        // Routes discount
        Route::prefix('discounts')->controller(DiscountController::class)->group(function () {
            // Routes create new discount
            Route::post('/add', 'store');
            // Routes update discount
            Route::put('/update/{id}', 'update');
            // Routes delete discount
            Route::delete('/delete/{id}', 'delete');
        });
    });
});
