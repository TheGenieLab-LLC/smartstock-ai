<?php
use App\Http\Controllers\API\ForecastController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

// API Routes with Sanctum authentication
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('/forecasts', [ForecastController::class, 'index']);
    Route::get('/forecasts/{productId}', [ForecastController::class, 'show']);
    Route::post('/forecasts/generate', [ForecastController::class, 'generate']);
    Route::get('/analytics', [ForecastController::class, 'analytics']);
});

// Shopify Webhooks
Route::middleware(['shopify.webhook'])->prefix('webhooks/shopify')->group(function () {
    Route::post('/orders/create', [WebhookController::class, 'ordersCreate']);
    Route::post('/app/uninstalled', [WebhookController::class, 'appUninstalled']);
});
