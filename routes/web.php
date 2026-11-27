<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppShopController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public storefront (navbar + footer) ─────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/produtos', [SiteController::class, 'products'])->name('products');
Route::get('/produtos/{slug}', [SiteController::class, 'product'])->name('product');
Route::get('/lojas', [SiteController::class, 'stores'])->name('stores');
Route::get('/lojas/{slug}', [SiteController::class, 'store'])->name('store');
Route::get('/carrinho', [CartController::class, 'index'])->name('cart');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');

// ─── Auth (blank layout, guest only) ─────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (seller / admin, sidebar + topbar, guarded) ─────────────
Route::middleware('auth.mock')->prefix('app')->group(function () {
    Route::get('/', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/produtos', [AppShopController::class, 'products'])->name('app.products');
    Route::get('/pedidos', [AppShopController::class, 'orders'])->name('app.orders');
    Route::get('/vendedores', [AppController::class, 'sellers'])->name('app.sellers');
    Route::get('/repasses', [AppController::class, 'payouts'])->name('app.payouts');
    Route::get('/avaliacoes', [AppController::class, 'reviews'])->name('app.reviews');
    Route::get('/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', [], 404));
