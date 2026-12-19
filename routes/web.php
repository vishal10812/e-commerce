<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerProductController;
use App\Http\Controllers\MerchantProductController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Home / Storefront Entry
Route::get('/', function () {
    if (auth()->check()) {
        $dashboardRoutes = [
            'Super Admin' => 'super-admin.dashboard',
            'Merchant' => 'merchant.dashboard',
            'Customer' => 'customer.dashboard',
        ];

        $routeName = $dashboardRoutes[auth()->user()->role?->name] ?? null;

        if ($routeName) {
            return redirect()->route($routeName);
        }
    }

    return view('welcome');
})->name('home');

// Guest Routes (Unified Login & Customer Signup)
Route::middleware('guest')->group(function (): void {
    Route::get('/login', function (Request $request) {
        return view('auth.login', [
            'initialTab' => $request->query('tab') === 'signup' ? 'signup' : 'login',
        ]);
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', function () {
        return view('auth.login', [
            'initialTab' => 'signup',
        ]);
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Authenticated Routes
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Super Admin Routes
Route::middleware(['auth', 'role:Super Admin'])
    ->prefix('super-admin')
    ->group(function (): void {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])
            ->name('super-admin.dashboard');
        Route::post('/merchants', [SuperAdminController::class, 'storeMerchant'])
            ->name('super-admin.merchants.store');
        Route::patch('/merchants/{merchant}', [SuperAdminController::class, 'updateMerchant'])
            ->name('super-admin.merchants.update');
        Route::patch('/merchants/{merchant}/status', [SuperAdminController::class, 'toggleStatus'])
            ->name('super-admin.merchants.toggle-status');
        Route::delete('/merchants/{merchant}', [SuperAdminController::class, 'destroyMerchant'])
            ->name('super-admin.merchants.destroy');
    });

// Merchant Routes
Route::middleware(['auth', 'role:Merchant'])
    ->prefix('merchant')
    ->name('merchant.')
    ->group(function (): void {
        Route::get('/dashboard', [MerchantProductController::class, 'dashboard'])
            ->name('dashboard');
        Route::resource('products', MerchantProductController::class)
            ->except(['show']);
    });

// Customer Routes
Route::middleware(['auth', 'role:Customer'])
    ->prefix('customer')
    ->group(function (): void {
        Route::get('/dashboard', [CustomerProductController::class, 'dashboard'])
            ->name('customer.dashboard');
        Route::get('/products/{product}', [CustomerProductController::class, 'show'])
            ->name('customer.products.show');
        Route::get('/cart', [CartController::class, 'index'])
            ->name('customer.cart.index');
        Route::post('/cart/products/{product}', [CartController::class, 'store'])
            ->name('customer.cart.store');
        Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])
            ->name('customer.cart.update');
        Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])
            ->name('customer.cart.destroy');
    });
