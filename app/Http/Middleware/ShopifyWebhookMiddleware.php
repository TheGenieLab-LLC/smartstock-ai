<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ShopifyWebhookMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $hmacHeader = $request->header('X-Shopify-Hmac-Sha256');
        $data = $request->getContent();
        $webhookSecret = config('services.shopify.webhook_secret');

        $calculatedHmac = base64_encode(hash_hmac('sha256', $data, $webhookSecret, true));

        if (!hash_equals($hmacHeader, $calculatedHmac)) {
            Log::warning('Invalid Shopify webhook signature', [
                'expected' => $calculatedHmac,
                'received' => $hmacHeader,
            ]);

            return response('Unauthorized', 401);
        }

        return $next($request);
    }
}
