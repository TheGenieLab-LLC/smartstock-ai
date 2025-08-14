<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware aliases.
     *
     * These middleware may be assigned to groups or used individually.
     */
    protected $middlewareAliases = [
        'auth'       => \App\Http\Middleware\Authenticate::class,
        'guest'      => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'shop.auth'  => \App\Http\Middleware\ShopAuth::class, // 👈 added
        'shopify.webhook' => \App\Http\Middleware\ShopifyWebhookMiddleware::class,
    ];
}
