<?php
namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\Product;
use App\Models\SalesData;
use App\Jobs\GenerateForecastsJob;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class WebhookController extends Controller
{
    public function ordersCreate(Request $request): Response
    {
        $orderData = $request->all();
        $shopDomain = $request->header('X-Shopify-Shop-Domain');

        $shop = Shop::where('shop_domain', $shopDomain)->first();
        if (!$shop) {
            return response('Shop not found', 404);
        }

        try {
            foreach ($orderData['line_items'] as $lineItem) {
                $product = Product::where('shop_id', $shop->id)
                    ->where('shopify_id', $lineItem['product_id'])
                    ->first();

                if ($product) {
                    SalesData::create([
                        'shop_id' => $shop->id,
                        'product_id' => $product->id,
                        'variant_id' => $lineItem['variant_id'],
                        'quantity' => $lineItem['quantity'],
                        'price' => $lineItem['price'],
                        'sale_date' => Carbon::parse($orderData['created_at'])->toDateString(),
                        'order_id' => $orderData['id'],
                    ]);

                    // Queue forecast update for this product
                    GenerateForecastsJob::dispatch($shop, $product->id);
                }
            }

            Log::info('Order webhook processed', [
                'shop' => $shopDomain,
                'order_id' => $orderData['id'],
            ]);

            return response('OK', 200);
        } catch (\Exception $e) {
            Log::error('Order webhook processing failed', [
                'shop' => $shopDomain,
                'error' => $e->getMessage(),
            ]);

            return response('Error processing webhook', 500);
        }
    }

    public function appUninstalled(Request $request): Response
    {
        $shopDomain = $request->header('X-Shopify-Shop-Domain');

        $shop = Shop::where('shop_domain', $shopDomain)->first();
        if ($shop) {
            $shop->update(['is_active' => false]);

            Log::info('App uninstalled', ['shop' => $shopDomain]);
        }

        return response('OK', 200);
    }
}
