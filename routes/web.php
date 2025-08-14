<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ShopifyAuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Step 1: Install app on Shopify store
Route::get('/install', [ShopifyAuthController::class, 'install'])
    ->name('shopify.install');

// Step 2: OAuth callback from Shopify
Route::get('/auth/callback', [ShopifyAuthController::class, 'callback'])
    ->name('shopify.callback');

// Step 3: Protected routes (require shop connection)
Route::middleware('shop.auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');
});
