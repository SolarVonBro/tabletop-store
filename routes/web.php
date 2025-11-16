<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminGameController;
use App\Http\Controllers\AdminCategoryController;

Route::get('/', function () {
    $games = \App\Models\Game::where('is_active', true)->latest()->limit(8)->get();
    return view('welcome', ['games' => $games]);
})->name('home');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{game:id}', [GameController::class, 'show'])->name('games.show');

Route::get('/categories/{category:id}', [CategoryController::class, 'show'])->name('categories.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/orders', [ProfileController::class, 'orders'])->name('profile.orders');
    Route::get('/profile/orders/{id}', [ProfileController::class, 'showOrder'])->name('profile.show-order');
    Route::get('/profile/reviews', [ProfileController::class, 'reviews'])->name('profile.reviews');

    Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
    Route::post('/cart/add/{game:slug}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{cartItemId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    Route::get('/checkout', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{orderId}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::post('/games/{game:id}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{reviewId}', [ReviewController::class, 'delete'])->name('reviews.delete');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/games', [AdminGameController::class, 'index'])->name('admin.games.index');
    Route::get('/games/create', [AdminGameController::class, 'create'])->name('admin.games.create');
    Route::post('/games', [AdminGameController::class, 'store'])->name('admin.games.store');
    Route::get('/games/{game:id}/edit', [AdminGameController::class, 'edit'])->name('admin.games.edit');
    Route::post('/games/{game:id}/update', [AdminGameController::class, 'update'])->name('admin.games.update');
    Route::delete('/games/{game}', [AdminGameController::class, 'destroy'])->name('admin.games.destroy');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::post('/categories/{category}/update', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');
});
